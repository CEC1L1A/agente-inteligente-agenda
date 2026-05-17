<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$resultado = $conexion->query("SELECT * FROM tareas");

header("Content-Type: text/plain");

while ($fila = $resultado->fetch_assoc()) {

    $id = $fila['id'];
    $tipo = $fila['tipo'];
    $materia = strtolower($fila['materia']);
    $fecha = str_replace("-", "_", $fila['fecha']);
    $estado = $fila['estado'];

    echo "tarea($id, $tipo, $materia, $fecha, $estado).\n";
}
?>