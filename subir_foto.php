<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");

$dia = $_POST['dia'];

$fecha = date("Y-m") . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);

$nombre = time() . "_" . $_FILES['foto']['name'];

move_uploaded_file($_FILES['foto']['tmp_name'], "imagenes/" . $nombre);

$conexion->query("INSERT INTO tareas (tipo, materia, fecha, estado)
VALUES ('foto', '$nombre', '$fecha', 'pendiente')");

echo "ok";
?>