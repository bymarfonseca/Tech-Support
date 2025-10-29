<?php
require_once("./_db.php");
session_start();
 
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el ID del ticket"]);
    exit();
}
 
$id = intval($_GET['id']);
$consulta = "SELECT * FROM tickets WHERE id = $id LIMIT 1";
$resultado = mysqli_query($conexion, $consulta);
 
if ($ticket = mysqli_fetch_assoc($resultado)) {
    echo json_encode($ticket);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Ticket no encontrado"]);
}
 
mysqli_free_result($resultado);
mysqli_close($conexion);
?>
