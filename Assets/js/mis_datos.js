// ------------------------------------------------
// CARGAR DATOS USUARIO
// ------------------------------------------------
fetch('../Controlador/mis_datos.php')

.then(response => response.json())

.then(data => {

    // Nombre principal
    document.getElementById(
        'nombreUsuario'
    ).innerText =
        data.nombre_completo;

    // Navbar
    document.getElementById(
        'nombreNavbar'
    ).innerText =
        data.usuario;

    // Rol
    document.getElementById(
        'rolUsuario'
    ).innerText =
        data.rol;

    // Tabla
    document.getElementById(
        'datoNombre'
    ).innerText =
        data.nombre_completo;

    document.getElementById(
        'datoEmail'
    ).innerText =
        data.email;

    document.getElementById(
        'datoTelefono'
    ).innerText =
        data.telefono;

})

.catch(error => {

    console.log(error);
});