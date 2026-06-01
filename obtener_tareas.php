<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$dia = $_GET['dia'];
$mes = $_GET['mes'];
$anio = $_GET['anio'];

$fecha = $anio . "-" . str_pad($mes,2,"0",STR_PAD_LEFT) . "-" . str_pad($dia,2,"0",STR_PAD_LEFT);

$resultado = $conexion->query("SELECT * FROM tareas WHERE fecha='$fecha'");

$tareas = [];

while ($fila = $resultado->fetch_assoc()) {
    $tareas[] = $fila;
}

echo json_encode($tareas);
?>