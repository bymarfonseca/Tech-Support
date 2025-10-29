<?php
require_once("_db.php");
 
$falla = strtoupper($_POST['Falla']);
$descripcion = strtoupper($_POST['descripcion']);
$departamento = strtoupper($_POST['departamento']);
$telefono = strtoupper($_POST['telefono']);
$extension = strtoupper($_POST['extension']);
$usuario = strtoupper($_POST['usuario']);
$estado = "pendiente";
 
// Consulta para obtener el último técnico asignado
$query = "SELECT tecnico_asignado FROM tickets ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conexion, $query);
 
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $ultimoTecnicoAsignado = $row['tecnico_asignado'];
    if ($ultimoTecnicoAsignado == 'Ricardo Chapa') {
        $tecnicoAsignado = 'Azael Chapa';
    } elseif ($ultimoTecnicoAsignado == 'Azael Chapa') {
        $tecnicoAsignado = 'Miguel Chapa';
    } elseif ($ultimoTecnicoAsignado == 'Miguel Chapa') {
        $tecnicoAsignado = 'Ricardo Chapa';
    }
} else {
    $tecnicoAsignado = 'Azael Chapa';
}
 
// Insertar nuevo ticket
$insert = "INSERT INTO tickets(falla, descripcion, departamento, telefono, extension, usuario, tecnico_asignado, estado)
           VALUES ('$falla', '$descripcion', '$departamento', '$telefono', '$extension', '$usuario', '$tecnicoAsignado', '$estado')";
 
$resultInsert = mysqli_query($conexion, $insert);
 
if ($resultInsert) {
    echo "<script>window.location.href= 'ticketsnuevos.php' ;</script>";
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}
 
mysqli_close($conexion);
?>