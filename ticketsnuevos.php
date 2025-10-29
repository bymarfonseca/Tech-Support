<html>

<head>
    <meta charset="UTF-8">
    <title>Asignación de Tickets de Soporte Técnico</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./img/favicon.ico">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>


<body style="background-image: url('./img/bg.jpg'); background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">
  <!-- Configura el fondo del cuerpo de la página -->
  <!-- background-image: url('./img/bg.jpg'); establece la imagen de fondo -->
  <!-- background-repeat: no-repeat; evita que la imagen de fondo se repita -->
  <!-- background-size: cover; ajusta la imagen de fondo para cubrir todo el cuerpo -->
  <!-- background-attachment: fixed; fija la imagen de fondo para que no se desplace con el contenido -->
 
  <div class="container-fluid d-flex justify-content-center align-items-center vh-100">
    <!-- Crea un contenedor fluido que ocupa toda la altura de la ventana -->
    <div class="card p-4" style="max-width: 95%;">
      <!-- Crea una tarjeta con relleno y un ancho máximo del 95% -->
 
      <h1 class="text-center mb-4">Asignación de Tickets de Soporte Técnico</h1>
 
      <!-- Formulario de creación de tickets -->
      <form id="ticketForm" action="guardar_ticket2.php" method="post">
        <!-- Define un formulario con el ID "ticketForm" que envía datos a "guardar_ticket2.php" mediante el método POST -->
 
        <!-- Campo de selección para el tipo de reporte -->
        <div class="mb-3">
          <label for="Falla" class="form-label">Tipo de reporte:</label>
          <select name="Falla" id="Falla" class="form-select" required>
            <!-- Define una etiqueta para un campo de selección -->
            <!-- class="form-select" aplica estilos de Bootstrap para campos de selección -->
            <!-- required hace que se deba seleccionar una opción antes de enviar el formulario -->
           
            <!-- Opciones del campo de selección -->
            <option value="" selected>Seleccione Tipo de falla</option>
            <!-- Crea una opción predeterminada con un valor vacío y seleccionada por defecto -->
            <option value="Sin internet">Sin internet</option>
            <!-- Define una opción con valor "Sin internet" -->
            <option value="PC">PC</option>
            <!-- Define una opción con valor "PC" -->
            <option value="laptop">Laptop</option>
            <!-- Define una opción con valor "laptop" -->
            <option value="Impresora">Impresora</option>
            <!-- Define una opción con valor "Impresora" -->
            <option value="Teclado">Teclado</option>
            <!-- Define una opción con valor "Teclado" -->
            <option value="Mouse">Mouse</option>
            <!-- Define una opción con valor "Mouse" -->
            <option value="Monitor">Monitor</option>
            <!-- Define una opción con valor "Monitor" -->
            <option value="telefono">Teléfono</option>
            <!-- Define una opción con valor "telefono" -->
          </select>
        </div>
 
        <!-- Campo de texto grande para descripción de la falla -->
        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción de la falla:</label>
          <textarea name="descripcion" id="descripcion" class="form-control" rows="5" placeholder="Descripción de la falla" required></textarea>
          <!-- Define una etiqueta para un campo de texto grande (textarea) -->
          <!-- class="form-control" aplica estilos de Bootstrap para campos de texto -->
          <!-- rows="5" establece el número de filas visibles -->
          <!-- placeholder="Descripción de la falla" muestra un texto de ejemplo en el campo -->
          <!-- required hace que este campo sea obligatorio de completar -->
        </div>
 
        <!-- Dos campos de texto en una fila -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="departamento" class="form-label">Departamento:</label>
            <input type="text" name="departamento" class="form-control" id="departamento" required>
            <!-- Define una etiqueta para un campo de texto -->
            <!-- class="form-control" aplica estilos de Bootstrap para campos de texto -->
            <!-- required hace que este campo sea obligatorio de completar -->
          </div>
          <div class="col-md-6 mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="text" name="telefono" class="form-control"  id="telefono">
            <!-- Define una etiqueta para un campo de texto -->
            <!-- class="form-control" aplica estilos de Bootstrap para campos de texto -->
          </div>
        </div>
 
        <!-- Dos campos de texto en otra fila -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="extension" class="form-label">Extensión:</label>
            <input type="text" name="extension" class="form-control" id="extension">
            <!-- Define una etiqueta para un campo de texto -->
            <!-- class="form-control" aplica estilos de Bootstrap para campos de texto -->
          </div>
          <div class="col-md-6 mb-3">
            <label for="usuario" class="form-label">Quien Reporta:</label>
            <input type="text" name="usuario" class="form-control" id="usuario" required>
            <!-- Define una etiqueta para un campo de texto -->
            <!-- class="form-control" aplica estilos de Bootstrap para campos de texto -->
            <!-- required hace que este campo sea obligatorio de completar -->
          </div>
        </div>
 
        <!-- Botón de envío del formulario -->
        <button type="submit" class="btn btn-primary">Crear Ticket</button>
        <!-- Define un botón de envío con estilos de Bootstrap -->
      </form>
    </div>
  </div>
</body>

</html>