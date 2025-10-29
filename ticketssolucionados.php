<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
 
$tipoUsuario = $_SESSION['usuario']['tipo'];
$currentPage = basename($_SERVER['PHP_SELF']);
 
if ($tipoUsuario === "soporte" && $currentPage !== 'ticketspendientessop.php') {
    header("Location: ticketspendientessop.php");
    exit();
} elseif ($tipoUsuario === "usuario" && $currentPage !== 'ticketsnuevos.php') {
    header("Location: ticketsnuevos.php");
    exit();
}
?>

<!-- Código HTML-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Tickets Pendientes</title>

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

    <div class = "container-fluid">
    <div class = "card p-4">
        <h1 class = "text-center mb-4" style = "padding: 10px">Tickets Solucionados</h1>
        <table id = "ticketstable" class = "table table-striped">
            <thead>
                <tr> <!-- Parte de arriba de la tabla -->
                    <th>ID</th>
                    <th>Falla</th>
                    <th>Descripción</th>
                    <th>Departamento</th>
                    <th>Teléfono</th>
                    <th>Extensión</th>
                    <th>Usuario</th>
                    <th>Técnico Asignado</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Solución</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> <!-- Contenido de la tabla -->

            </tbody>
        </table>
    </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarModalLabel">Editar Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control">
                            <option value="pendiente">Pendiente</option>
                            <option value="solucionado">Solucionado</option>
                            <option value="baja">Baja</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inventario">Número de Inventario</label>
                        <input type="text" class="form-control" id="inventario" name="inventario" value="">
                    </div>
                    <div class="form-group">
                        <label for="solucion">Solución</label>
                        <textarea class="form-control" id="solucion" name="solucion" rows="4"></textarea>
                    </div>
                    <input type="hidden" id="ticketId" name="ticketId" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCambios()">Guardar cambios</button>
                </div>
            </div>
        </div>
    </div>
 
    <script>
        function actualizarTickets() {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'obtener_ticketssol.php', true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    const ticketsTable = document.getElementById('ticketstable');
                    const tbody = ticketsTable.getElementsByTagName('tbody')[0];
                    tbody.innerHTML = xhr.responseText;
                } else {
                    console.error('Error al obtener los tickets.');
                }
            };
            xhr.send();
        }
 
        setInterval(actualizarTickets, 3000);
        actualizarTickets();
 
        function abrirModalEditar(id) {
            const ticketIdInput = document.getElementById('ticketId');
            ticketIdInput.value = id;
 
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'get_tickets.php?id=' + id, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    const ticket = JSON.parse(xhr.responseText);
                    document.getElementById('estado').value = ticket.estado;
                    document.getElementById('inventario').value = ticket.inventario;
                    document.getElementById('solucion').value = ticket.solucion;
 
                    const modal = new bootstrap.Modal(document.getElementById('editarModal'));
                    modal.show();
                } else {
                    console.error('Error al obtener el ticket');
                }
            };
            xhr.onerror = function () {
                console.error('Error en la solicitud AJAX');
            };
            xhr.send();
        }

        function guardarCambios(){
            var ticketIdInput = document.getElementById('ticketId');
            var id = ticketIdInput.value;
            var estado=document.getElementById('estado');
            var solucion=document.getElementById('solucion');
            var inventario=document.getElementById('inventario');
            var xhr=new XMLHttpRequest();
            xhr.open('POST', 'guardar_ticket.php') // Mandar los campos en el MODAL por POST al archivo. Es el encargado de guardarlos.
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload=function(){
                if(xhr.status === 200){
                    alert("Registro actualizado exitosamente.");
                }
            };
            xhr.onerror=function(){
                alert('Error en la solicitud AJAX para actualizar el registro.');
            };
            xhr.send('ticketId'+ id + '&estado' + estado + '&solucion' + solucion + '&inventario' + inventario);
        }

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>