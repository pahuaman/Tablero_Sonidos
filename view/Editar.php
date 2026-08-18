<?php

    require_once '../model/Conectar.php';
    require_once '../model/ManejoObjeto.php';
    require_once '../model/paginacion.php';

    // Obtener los parámetros de la URL
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $ruta = isset($_GET['ruta']) ? $_GET['ruta'] : null;

    // Asegúrate de que se haya pasado un ID y ruta válida
    if (!$id || !$ruta) {

        die("Error: No se proporcionó el ID o la ruta del archivo.");
        
    }//if

    // Conexión a la base de datos
    $db = new Conectar();
    $conexion = $db->conexion();
    $gestorAudio = new ManejoObjeto($conexion);

    // Obtener los detalles del audio
    $audio = $gestorAudio->getEntradaPorId($id);

?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Audio</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="../css/style.css">
    
    <!-- Font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- Link JQuery -->
    <script src="../js/jquery-3.3.1.js"></script>

</head>
<body>

    <div class="form-container">

        <h2>Editar Audio</h2>

        <form action="../controller/editar_audio.php" method="post" enctype="multipart/form-data" name="form1">

            <!-- Campo para ingresar el nombre del archivo -->
            <label for="nombre">Nombre del audio:</label>
            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($audio->getNombreArchivo()); ?>" placeholder="Ingresa el nombre del archivo" required><br><br>

            <!-- Mostrar la ruta del archivo para no perderla -->
            <label for="ruta">Ruta del archivo actual:</label>
            <input type="text" name="ruta" id="ruta" value="<?php echo htmlspecialchars($audio->getRutaArchivo()); ?>" readonly><br><br>

            <label for="audio">Selecciona un archivo de audio (.mp3):</label>
            <input type="file" name="audio" id="audio" accept=".mp3"><br><br>

            <!-- Campo oculto para pasar el ID del archivo -->
            <input type="hidden" name="id" value="<?php echo $audio->getId(); ?>">

            <input type="submit" value="Actualizar Audio">

        </form>

        <nav>
            <a href="../index.php">Regresar al menu principal</a>
            <a href="Formulario.php">Añadir nuevo sonido</a>
        </nav>

    </div>

    <!-- Link main.js -->
    <script src="../js/main.js"></script>

</body>
</html>