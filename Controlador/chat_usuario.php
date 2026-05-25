<?php

header('Content-Type: application/json');

// =====================================================
// MENSAJE
// =====================================================

$mensaje =
    strtolower(
        trim(
            $_POST['mensaje'] ?? ''
        )
    );

// =====================================================
// VALIDAR
// =====================================================

if (!$mensaje) {

    echo json_encode([

        'respuesta' =>
            'Escribe una pregunta.'

    ]);

    exit;
}

// =====================================================
// RESPUESTAS RÁPIDAS
// =====================================================

$respuestasRapidas = [

    'hola' =>
        '👋 Hola, ¿cómo puedo ayudarte?',

    'gracias' =>
        '😊 ¡De nada!',

    'prestamo' =>
        '📖 Aquí solo puedes reservar libros.',

    'reserva' =>
        '📑 Presiona el botón Reservar Libro.',

    'sql' =>
        '🗄️ Te recomiendo Introducción a SQL.',

    'python' =>
        '🐍 Te recomiendo Python Crash Course.',

    'ia' =>
        '🤖 Tenemos libros de Inteligencia Artificial.',

    'programacion' =>
        '💻 Te recomiendo Clean Code y JavaScript Moderno.',

    'redes' =>
        '🌐 Te recomiendo Redes de Computadoras.',

    'adeudo' =>
        '💰 Tus adeudos aparecen en Mis Libros.'

];

// =====================================================
// RESPUESTA INSTANTÁNEA
// =====================================================

foreach (

    $respuestasRapidas as $clave => $respuesta

) {

    if (

        strpos(
            $mensaje,
            $clave
        ) !== false

    ) {

        echo json_encode([

            'respuesta' =>
                $respuesta

        ]);

        exit;
    }
}

// =====================================================
// PROMPT IA
// =====================================================

$prompt = "

Eres MAPACHTLI IA.

Asistente inteligente de biblioteca.

Responde corto, claro y amigable.

Usuario:
$mensaje

";

// =====================================================
// DATOS IA
// =====================================================

$data = [

    'model' => 'phi3:mini',

    'prompt' => $prompt,

    'stream' => false,

    'options' => [

        'temperature' => 0.6,

        'num_predict' => 120

    ]

];

// =====================================================
// CURL
// =====================================================

$ch =
    curl_init(
        'http://127.0.0.1:11434/api/generate'
    );

curl_setopt(
    $ch,
    CURLOPT_RETURNTRANSFER,
    true
);

curl_setopt(
    $ch,
    CURLOPT_POST,
    true
);

curl_setopt(
    $ch,
    CURLOPT_POSTFIELDS,
    json_encode($data)
);

curl_setopt(
    $ch,
    CURLOPT_HTTPHEADER,
    [

        'Content-Type: application/json'

    ]
);

curl_setopt(
    $ch,
    CURLOPT_TIMEOUT,
    60
);

// =====================================================
// RESPUESTA
// =====================================================

$response =
    curl_exec($ch);

// =====================================================
// ERROR
// =====================================================

if (

    curl_errno($ch)

) {

    echo json_encode([

        'respuesta' =>
            '❌ Error conectando con la IA.'

    ]);

    curl_close($ch);

    exit;
}

curl_close($ch);

// =====================================================
// JSON
// =====================================================

$resultado =
    json_decode(
        $response,
        true
    );

// =====================================================
// RESPUESTA FINAL
// =====================================================

echo json_encode([

    'respuesta' =>

        trim(
            $resultado['response']
            ?? 'No pude responder.'
        )

]);

?>