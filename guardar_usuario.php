<?php

// Primer paso: conectar la base de datos
require_once('./db.php');

// Traer los datos de la hoja de registro por método POST
$username=strtoupper($_POST['username']);
$nombre=strtoupper($_POST['nombre']);
$password=$_POST['password'];
$tipo=$_POST['tipo'];
$hashedPassword=password_hash($password, PASSWORD_DEFAULT);
$sql = "insert into usuarios(usuario, contraseña, nombre, tipo) VALUES ('$username', '$hashedPassword', '$nombre', '$tipo')"; // Insertar los datos

// Confirmación si se guardó o error
if($conexion->query($sql) === true){
    echo "<script>alert('Usuario guardado correctamente';</script>";
    echo "<script>window.location.href = 'registro.php';</script>";
}else{
    echo "<script>alert('Error al registrar el usuario: " . $conexion->error . "';</script>";
    echo "<script>window.location.href = 'registro.php'; </script>";
}

// Cierre de la conexion
$conexion -> close();

?>