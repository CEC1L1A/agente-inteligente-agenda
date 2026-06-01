<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

if(isset($_FILES['audio'])){

    $dia = $_POST['dia'];
    $mes = $_POST['mes'];
    $anio = $_POST['anio'];

    $fecha = $anio . "-" . str_pad($mes,2,"0",STR_PAD_LEFT) . "-" . str_pad($dia,2,"0",STR_PAD_LEFT);

    $nombre = "audio_" . time() . ".webm";
    $ruta = "audios/" . $nombre;

    if(move_uploaded_file($_FILES['audio']['tmp_name'], $ruta)){

        $conexion->query("INSERT INTO tareas (tipo, materia, fecha, estado)
        VALUES ('audio', '$nombre', '$fecha', 'pendiente')");

        echo "ok";

    } else {
        echo "error mover";
    }

} else {
    echo "no audio";
}
?>