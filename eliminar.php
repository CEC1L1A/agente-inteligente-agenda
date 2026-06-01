<?php
$conexion = new mysqli("localhost","root","","agenda_inteligente");

$id = $_GET['id'];

$conexion->query("DELETE FROM tareas WHERE id=$id");

echo "ok";
?>