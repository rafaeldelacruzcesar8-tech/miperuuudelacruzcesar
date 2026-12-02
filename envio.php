<?php
require 'db.php';
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }

try {
    $con = conectar();
    preparar_tabla($con);
    $st = $con->prepare("INSERT INTO mensajes (nombres, direccion, email, comentarios) VALUES (?,?,?,?)");
    $st->bind_param('ssss',
        $_POST['nombres'], $_POST['direccion'], $_POST['email'], $_POST['comentarios']);
    $st->execute();
    $msg = 'Datos enviados correctamente';
} catch (Throwable $e) {
    error_log($e->getMessage());
    $msg = 'Problemas al enviar';
}
echo "<script>alert(" . json_encode($msg) . ");window.location.href='index.html';</script>";
