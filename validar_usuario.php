<?php # Página para validar los inputs del usuario y contraseña con la base de datos.
session_start();
 
# Enlace de conexión 
require_once('_db.php'); # Utiliza todos los datos en ese archivo
$username = $_POST['username']; # Llamado igual que en el index. Se lo trae de HTML
$password = $_POST['password']; # Llamado igual que en el index. Se lo trae de HTML

$sql = "SELECT * FROM usuarios WHERE usuario = '$username'"; # Traerá todo campo donde el usuario en la bd sea igual a lo puesto en la página.
$result = $conexion->query($sql); # Ejecutar la consulta guardada en la consulta $sql

# Validación de que sí haya encontrado el usuario
if ($result->num_rows > 0){ # Sí lo encontró entonces
    $row = $result->fetch_assoc();
    $hashedPassword = $row['contraseña'];  # Almacena la contraseña que está en esa fila. Se lo trae de la bd

    # Verificación del password hasheado
    if(password_verify(password: $password, hash: $hashedPassword)){
        $tipoUsuario = $row['tipo']; # En corchetes los campos que va trayendo de la bd
        $nombreUsuario = $row['nombre'];
        $_SESSION['usuario'] = [
            'tipo' => $tipoUsuario,
            'nombre' => $nombreUsuario # Si ambas contraseñas hasehadas coinciden, se almacenan los datos en estas dos.
        ];

        # Asignación de la página que se abrirá dependiendo del tipo de usuario
        if($tipoUsuario === "soporte"){
             header(header: "Location: ticketspendientessop.php");
        }else{
            if($tipoUsuario === "usuario"){
                header(header: "Location: ticketsnuevos.php");
            }else{
                if ($tipoUsuario === "administrador"){
                    header(header: "Location: registro.php");
                }
            }
        }
    exit();
    }
}
$conexion->close();
?>