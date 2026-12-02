<?php
mysqli_report(MYSQLI_REPORT_OFF);
foreach (['MYSQLHOST','MYSQLPORT','MYSQLUSER','MYSQLDATABASE'] as $k) {
    echo $k . ' = ' . (getenv($k) ?: '(VACIA)') . '<br>';
}
echo 'MYSQLPASSWORD = ' . (getenv('MYSQLPASSWORD') ? '(definida)' : '(VACIA)') . '<br><br>';
$c = @new mysqli(getenv('MYSQLHOST'), getenv('MYSQLUSER'), getenv('MYSQLPASSWORD'), getenv('MYSQLDATABASE'), (int)getenv('MYSQLPORT'));
echo $c->connect_error ? 'ERROR: ' . $c->connect_error : 'CONEXION OK';
