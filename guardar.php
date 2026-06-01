<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$tipo = $_POST['tipo'];
$materia = $_POST['materia'];
$dia = $_POST['dia'];
$mes = $_POST['mes'];
$anio = $_POST['anio'];

$fecha = $anio . "-" . str_pad($mes,2,"0",STR_PAD_LEFT) . "-" . str_pad($dia,2,"0",STR_PAD_LEFT);

$sql = "INSERT INTO tareas (tipo, materia, fecha, estado)
VALUES ('$tipo', '$materia', '$fecha', 'pendiente')";

$conexion->query($sql);

echo "ok";
?>