<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$id = $_GET['id'];

$conexion->query("UPDATE tareas SET estado='completado' WHERE id=$id");

echo "ok";
?>