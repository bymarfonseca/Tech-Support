<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Usuarios Nuevos</title>
    <style>

        body{
            padding-top: 70px; /* espacio debajo del navbar fijo */
            transition: padding-top 0.3s ease;
        }

        body.menu-abierto{
            padding-top: 300px
        }

        .container .form-registro{
            max-width: 400px;
            margin: 0 auto;
        };

        .navbar-nav .nav-link {
            color: black;
            opacity: 1;
            position: relative;
            transition: opacity 0.2s ease;
            text-decoration: none;
        };

        .navbar-nav .nav-link:before{
            content:" ";
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px; /* Desplaza la línea 2 pixeles hacia arriba */
            left: 0;
            background-color: black;
            visibility: hidden;
            transform: scaleX(0);
            transition: visibility 0s linear 0.2s ease;
        };

        .navbar-nav .nav-link:hover:before{
            visibility: visible;
            transform: scaleX(1); /* Tamaño original */
            transition-delay: 0s;
        };
    </style>
</head>

<body>

    <?php
    include('./menu.html')
    ?>

    <div class="container form-registro">
        <div class="card p-4">
            <h1 class="text-center-mb-4">Registro de usuario</h1>
            <form action="" method="post">
                <div class="form-group"> <!--Registro del usuario-->
                    <label for="username">Usuario</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Ingrese su usuario" required>
                </div>

                <div class="form-group"> <!--Registro del nombre-->
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>
                </div>

                <div class="form-group"> <!--Registro de la contraseña placed en soporte automáticamente-->
                    <label for="password">Contraseña</label> 
                    <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required>
                    <input type="hidden" class="form-control" id="tipo" name="tipo" value="soporte" required>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function(){
            const navbarCollapse = document.getElementById('navbarNav');
            const body = document.body;
            
            navbarCollapse.addEventListener('Show.bs.collapse', function()){
                body.classList.add('menu-abierto');
            });
            navbarCollapse.addEventListener('hidden.bs.collapse', function(){
                body.classList.remove('menu-abierto');
            });
        }
    </script>

</body>
</html>