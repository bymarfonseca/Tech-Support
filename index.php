<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> <!-- link bootstrap con los estilos predefinidos-->
    <style>
        body {
            background-image: url('./img/bg.jpg');
            background-size: cover; /* imagen cubra el background */
            background-repeat: no-repeat;
            background-position: center;
            min-height: 100vh;
        }

        h2 {
            color: white;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 10px; /* redondeo del contenedor del login */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); /* 10px difuminado con un 0.2 de opacidad */
            width: 30%;
        }
    </style> <!-- los que no están en el bootstrap -->
    <title>Centro de Atención y Soporte de Informática</title>
</head>

<body>
    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <h2 class="mb-4 text-center">Centro de Atención y Soporte de Informática</h2>  

    <div class="login-container">
        <h4 class="mb-4 text-center">Inicio de sesión</h4>
        <!-- mb4: margin bottom 4px -->
        <form action="validar_usuario.php" method="post">
            <div class ="mb-3"> 
                <label for="username" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Ingrese su usuario" required autofocus>
                <!-- required autofocus: campo necesario -->
            </div>

            <div class ="mb-3"> 
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required autofocus>
            </div>

            <div class="d-grid">
                <button type="submit" class= "btn btn-primary">Iniciar sesión</button>
            </div>

        </form>
    
    </div>
    </div>

</body>
</html>