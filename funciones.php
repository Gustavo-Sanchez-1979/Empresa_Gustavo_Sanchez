<?php
// --- Conexión a la base de datos ---
function conectarDB() {
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "empresa_db";

    $conexion = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conexion->connect_error) {
        die("❌ Error de conexión: " . $conexion->connect_error);
    }
    $conexion->set_charset("utf8");
    return $conexion;
}

// --- Obtener listado de clientes ---
function obtenerClientes() {
    $conexion = conectarDB();
    $sql = "SELECT nombre, apellido, empresa, domicilio, ciudad, pais, telefono, email FROM clientes";
    $resultado = $conexion->query($sql);
    $conexion->close();
    return $resultado;
}