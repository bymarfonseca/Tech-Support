<?php # Página de conexión con el servidor base de datos
$host = "localhost";
$user = "root";
$password = "";
$database = "soporte"; # Variables

$conexion = mysqli_connect(hostname: $host, username: $user, password: $password, database: $database);
if(!$conexion){
    echo "No se realizó la conexión a la base de datos, el error fue: " . mysqli_connect_error(); # el . dice por qué se hizo el error
}
?>