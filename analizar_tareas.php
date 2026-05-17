<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$resultado = $conexion->query("SELECT * FROM tareas");

$hoy = date("Y-m-d");

$diasUrgentes = [];

while ($fila = $resultado->fetch_assoc()) {

    if ($fila['estado'] == 'pendiente' && $fila['fecha'] <= $hoy) {

        $diasUrgentes[] = $fila['fecha']; 
        // 🔥 ENVIAMOS FECHA COMPLETA
    }
}

echo json_encode($diasUrgentes);
?>