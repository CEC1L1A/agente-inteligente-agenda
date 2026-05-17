<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$tipo = $_POST['tipo'];
$materia = $_POST['materia'];
$dia = $_POST['dia'];

$fecha = date("Y-m") . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);

$sql = "INSERT INTO tareas (tipo, materia, fecha, estado)
VALUES ('$tipo', '$materia', '$fecha', 'pendiente')";

$conexion->query($sql);

echo "ok";
?>