<?php
// Lista los mensajes guardados (para comprobar que la base de datos funciona).
require 'db.php';
$con = conectar(); preparar_tabla($con);
$r = $con->query("SELECT * FROM mensajes ORDER BY id DESC");
?><!doctype html><meta charset="utf-8"><title>Mensajes</title>
<h2>Mensajes recibidos</h2>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Nombres</th><th>Direccion</th><th>Email</th><th>Comentarios</th><th>Fecha</th></tr>
<?php while ($f = $r->fetch_assoc()): ?>
<tr><?php foreach ($f as $v) echo '<td>'.htmlspecialchars((string)$v).'</td>'; ?></tr>
<?php endwhile; ?></table>
