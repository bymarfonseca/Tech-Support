<?php

require_once("./_db.php");

$estado=strtoupper($_POST['estado']); // Hacer mayúsculas
$solucion=strtoupper($_POST['solucion']);
$inventario=strtoupper($_POST['inventario']);
$ticketid = $_POST['ticketid'];

$query = "UPDATE tickets SET estado=?, inventario=?, solucion=? WHERE id=?";

$stmt = $conexion->prepare($query);
$stmt->bind_param("sssi", $estado, $inventario, $solucion, $ticketid);

if ($stmt->execute()){
    echo "success";
}else{
    echo "error: " . $stmt-> error;
} $stmt-> close();

?>