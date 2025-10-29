<?php
// Importar la conexión a la base de datos.
require_once("./_db.php");
session_start();

// Obtener el nombre del usuario logueado
$nombreUsuario = $_SESSION['usuario']['nombre'] ?? '';

// Consulta para obtener los tickets con estado pendiente
$consulta = "SELECT *, DATE_FORMAT(fecha, '%d/%m/%y %h:%i %p') AS fecha_formateada 
             FROM tickets
             WHERE estado = 'solucionado' 
             ORDER BY fecha DESC"; // Se quita la línea de tecnico asignado ya que el admin verá todos los tickets asignados no solo los que se le asignan a él.
$resultado = mysqli_query($conexion, $consulta); 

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
    echo "<td><button class='btn btn-primary' onclick='abrirModalEditar({$row['id']})'>Editar</button></td>";
    echo "</tr>";
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>
