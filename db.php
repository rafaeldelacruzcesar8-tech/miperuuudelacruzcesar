<?php
// Conexion a MySQL: usa las variables de Railway; si no existen, usa XAMPP local.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar() {
    $host = getenv('MYSQLHOST')     ?: 'localhost';
    $user = getenv('MYSQLUSER')     ?: 'root';
    $pass = getenv('MYSQLPASSWORD') ?: '';
    $db   = getenv('MYSQLDATABASE') ?: 'academia';
    $port = (int)(getenv('MYSQLPORT') ?: 3306);
    $con = new mysqli($host, $user, $pass, $db, $port);
    $con->set_charset('utf8mb4');
    return $con;
}

function preparar_tabla($con) {
    $con->query("CREATE TABLE IF NOT EXISTS mensajes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombres VARCHAR(150) NOT NULL,
        direccion VARCHAR(200),
        email VARCHAR(150),
        comentarios TEXT,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}
