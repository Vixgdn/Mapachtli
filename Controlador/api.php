<?php
// api.php - Backend para Mapachtli (Tabla usuarios_biblioteca)
header('Content-Type: application/json; charset=utf-8');

// --- CONFIGURACIÓN ---
$temp_file = 'temp_scan.json'; // Archivo temporal para el polling del escáner

// Configuración de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestion_usuarios'); 

// --- 1. CONEXIÓN DB ---
function conectarDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['status' => 'error', 'message' => "Error de conexión DB: " . $conn->connect_error]));
    }
    $conn->set_charset("utf8");
    return $conn;
}

// --- 2. FUNCIONES AUXILIARES (SCRAPING) ---
function obtenerHtmlConCurl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; Android 10; SM-A205U) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.120 Mobile Safari/537.36');
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    $html = curl_exec($ch);
    curl_close($ch);
    return $html;
}

function limpiarTexto($texto) {
    return trim(preg_replace('/\s+/', ' ', $texto));
}

function extraerDatosTecNM($url) {
    $html = obtenerHtmlConCurl($url);
    if (!$html || strlen($html) < 500) return null;

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    $datos = [];

    // XPaths basados en la estructura típica de credenciales TecNM
    $queries = [
        'numero_control' => "//td[contains(., 'mero de control') or contains(., 'Control')]/following-sibling::td",
        'nombre' => "//td[contains(., 'Nombre completo')]/following-sibling::td",
        'carrera' => "//td[contains(., 'Carrera')]/following-sibling::td",
        'curp' => "//td[contains(., 'CURP')]/following-sibling::td"
    ];

    foreach ($queries as $key => $query) {
        $nodos = $xpath->query($query);
        $datos[$key] = ($nodos->length > 0) ? limpiarTexto($nodos->item(0)->nodeValue) : '';
    }

    // Fallback con Regex
    if (empty($datos['numero_control'])) {
        if (preg_match('/Control.*?<td[^>]*>(.*?)<\/td>/is', $html, $m)) $datos['numero_control'] = limpiarTexto(strip_tags($m[1]));
        if (preg_match('/completo.*?<td[^>]*>(.*?)<\/td>/is', $html, $m)) $datos['nombre'] = limpiarTexto(strip_tags($m[1]));
        if (preg_match('/Carrera.*?<td[^>]*>(.*?)<\/td>/is', $html, $m)) $datos['carrera'] = limpiarTexto(strip_tags($m[1]));
        if (preg_match('/CURP.*?<td[^>]*>(.*?)<\/td>/is', $html, $m)) $datos['curp'] = limpiarTexto(strip_tags($m[1]));
    }

    return $datos;
}

// --- 3. MANEJO DE PETICIONES (ROUTER) ---

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? ''; 

// A. POLLING (Frontend pide datos escaneados)
if ($method === 'GET' && $action === 'get_scan_data') {
    if (file_exists($temp_file)) {
        $content = file_get_contents($temp_file);
        echo $content; 
    } else {
        echo json_encode([]); 
    }
    exit;
}

// B. PETICIONES POST
if ($method === 'POST') {
    
    // --- CASO 1: RECEPCIÓN DE DATOS DEL ESCÁNER QR ---
    $rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);

    if ($jsonInput && isset($jsonInput['qr_data'])) {
        $url = $jsonInput['qr_data'];
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $datos = extraerDatosTecNM($url);
            if ($datos && !empty($datos['numero_control'])) {
                file_put_contents($temp_file, json_encode($datos));
                echo json_encode(['status' => 'success', 'message' => 'Datos extraídos.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'No se pudieron extraer datos.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'URL inválida.']);
        }
        exit;
    }

    // --- CASO 2: GUARDAR REGISTRO DESDE EL FORMULARIO WEB ---
    if ($action === 'save_data_and_photo') {
        
        $nc = $_POST['numero_control'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $curp = $_POST['curp'] ?? '';
        $carrera = $_POST['carrera'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo = $_POST['correo'] ?? ''; // El campo en tu BD es 'email', ojo aquí
        $edad = 0; // Valor por defecto si no viene en el formulario
        
        if (empty($nc) || empty($nombre)) {
            echo json_encode(['status' => 'error', 'message' => 'Faltan datos obligatorios.']);
            exit;
        }

        // Procesar Imagen BLOB (Directo a la BD)
        $fotoData = null;
        if (isset($_FILES['foto_archivo']) && $_FILES['foto_archivo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['foto_archivo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($ext, $allowed)) {
                // Leer el contenido binario del archivo
                $fotoData = file_get_contents($_FILES['foto_archivo']['tmp_name']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Formato de imagen no válido.']);
                exit;
            }
        }

        // Insertar en la BD 'gestion_usuarios' -> tabla 'usuarios_biblioteca'
        $conn = conectarDB();
        
        // QUERY: Adaptado a tu tabla `usuarios_biblioteca`
        // columnas: numero_control, curp, nombre, carrera, email, telefono, edad, foto
        // Usamos ON DUPLICATE KEY UPDATE para actualizar si existe
        
        $sql = "INSERT INTO usuarios_biblioteca (numero_control, curp, nombre, carrera, email, telefono, edad, foto) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                curp=VALUES(curp), nombre=VALUES(nombre), carrera=VALUES(carrera), 
                email=VALUES(email), telefono=VALUES(telefono), 
                foto=IFNULL(VALUES(foto), foto)"; // Solo actualiza foto si viene nueva

        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            // El parámetro 'b' es para BLOB (fotoData) pero en PHP mysqli bind_param 
            // a veces es complicado enviar binarios grandes directamente. 
            // Usaremos 's' (string) y send_long_data si fuera necesario, pero para fotos pequeñas 's' suele funcionar si no supera max_allowed_packet.
            // Para mayor seguridad usamos send_long_data.
            
            $null = NULL; // Placeholder para el blob en bind_param
            $stmt->bind_param("ssssssib", $nc, $curp, $nombre, $carrera, $correo, $telefono, $edad, $null);
            
            // Enviar datos binarios de la foto (índice 7, empezando desde 0)
            if ($fotoData !== null) {
                $stmt->send_long_data(7, $fotoData);
            }

            if ($stmt->execute()) {
                if (file_exists($temp_file)) unlink($temp_file);
                echo json_encode(['status' => 'success', 'message' => 'Estudiante registrado correctamente.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error BD: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error preparando consulta: ' . $conn->error]);
        }
        $conn->close();
        exit;
    }
}

// Si ninguna acción coincide
echo json_encode(['status' => 'error', 'message' => 'Acción no válida o método incorrecto.']);
?>