<?php
$conexion = new mysqli("localhost", "root", "", "agenda_inteligente");
 
$resultado = $conexion->query("SELECT * FROM tareas WHERE estado='pendiente'");
 
$urgentes       = 0;
$total          = 0;
$urgentesFechas = [];
$todasFechas    = [];
 
$hoy = date("Y_m_d");
 
// ── Construir archivo de hechos ───────────────────────────────────────
$hechos  = ":- dynamic tarea/5.\n";
$hechos .= ":- dynamic fecha_actual/1.\n";
$hechos .= "fecha_actual('$hoy').\n";
 
while ($fila = $resultado->fetch_assoc()) {
 
    $total++;
    $id    = (int)$fila['id'];
    $tipo  = strtolower(trim($fila['tipo']));
    $mat   = addslashes(strtolower(trim($fila['materia'])));
    $fecha = $fila['fecha'];
    $est   = strtolower(trim($fila['estado']));
 
    if (!in_array($fecha, $todasFechas)) $todasFechas[] = $fecha;
 
    $fp = str_replace("-", "_", $fecha);
    $hechos .= "tarea($id, '$tipo', '$mat', '$fp', '$est').\n";
}
 
// Escribir archivo temporal en la misma carpeta del proyecto
$tmpFile = "C:/xampp/htdocs/ceciweb/agenda/hechos_tmp.pl";
$tmpFile = str_replace("\\", "/", $tmpFile);
file_put_contents($tmpFile, $hechos);
 
// Ruta a agente.pl
$agentepl = "C:/xampp/htdocs/ceciweb/agenda/agente.pl";
 
// Goal para SWI-Prolog
$goal = "consult('$tmpFile'), consult('$agentepl'), findall(ID, es_urgente(ID), L), list_to_set(L, S), write(S), nl, halt.";
 
$cmd = "swipl -g \"$goal\" 2>nul";
$res = trim(shell_exec($cmd));
 
// Borrar temporal
@unlink($tmpFile);
 
// Parsear [1,2,3] o []
$idsUrgentes = [];
if (preg_match('/\[([^\]]+)\]/', $res, $m)) {
    $idsUrgentes = array_map('intval', explode(',', trim($m[1])));
}
 
// ── Contar urgentes ───────────────────────────────────────────────────
$resultado = $conexion->query("SELECT * FROM tareas WHERE estado='pendiente'");
 
while ($fila = $resultado->fetch_assoc()) {
    if (in_array((int)$fila['id'], $idsUrgentes)) {
        $urgentes++;
        if (!in_array($fila['fecha'], $urgentesFechas))
            $urgentesFechas[] = $fila['fecha'];
    }
}
 
echo json_encode([
    "urgentes"       => $urgentes,
    "total"          => $total,
    "urgentesFechas" => $urgentesFechas,
    "todasFechas"    => $todasFechas
]);
?>
 