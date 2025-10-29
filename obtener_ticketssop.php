<?php
// Importar la conexión a la base de datos.
require_once("./_db.php");
session_start();

// Obtener el nombre del usuario logueado
$nombreUsuario = $_SESSION['usuario']['nombre'] ?? '';

// Consulta para obtener los tickets con estado pendiente
$consulta = "SELECT *, DATE_FORMAT(fecha, '%d/%m/%y %h:%i %p') AS fecha_formateada 
             FROM tickets
             WHERE estado = 'pendiente' AND tecnico_asignado = '$nombreUsuario' 
             ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $consulta); // Discrimina para el tecnico asignado

while($row=mysqli_fetch_assoc($resultado)){
    // Información de cada fila de los tickets en la tabla.
    echo "<tr>";
    echo "<td>{$row['id']}</td>"; // De acuerdo a lo que tenemos en las tablas
    echo "<td>{$row['falla']}</td>";
    echo "<td>{$row['descripcion']}</td>";
    echo "<td>{$row['departamento']}</td>";
    echo "<td>{$row['telefono']}</td>";
    echo "<td>{$row['extension']}</td>";
    echo "<td>{$row['usuario']}</td>";
    echo "<td>{$row['tecnico_asignado']}</td>";
    echo "<td>{$row['fecha_formateada']}</td>";
    echo "<td>{$row['estado']}</td>";
    echo "<td>{$row['solucion']}</td>";
    echo "</tr>";
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>
