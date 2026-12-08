<?php
//inicia sesion
session_start();

$_SESSION = [];

//cierra sesion
session_destroy();

header("Location: index.php");
exit;
?>
