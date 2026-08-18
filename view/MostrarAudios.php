<?php

    require_once '../model/Conectar.php';
    require_once '../model/ManejoObjeto.php';

    $db          = new Conectar();
    $conexion    = $db->conexion();
    $gestorAudio = new ManejoObjeto($conexion);

    $categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : 'Todos';

    $audiosTodos = $gestorAudio->getContenido(0, 10000);

    if ($categoriaSeleccionada != 'Todos') {

        $audios = array_filter($audiosTodos, function($audio) use ($categoriaSeleccionada) {
            return strtolower($audio->getCategoria()) == strtolower($categoriaSeleccionada);
        });
        
    }//if
    else {
        $audios = $audiosTodos;
    }//else

?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Audios - <?php echo htmlspecialchars($categoriaSeleccionada); ?></title>

    <link rel="stylesheet" href="../css/style.css">

    <script src="../js/jquery-3.3.1.js"></script>

</head>
<body>

    <div class="banner">
        <img src="../img/frente2.jpg" alt="Portada Tablero de Sonidos">
    </div>  

    <nav class="botons">
        <a href="../index.php">Inicio</a>
        <a href="Formulario.php">Añadir nuevo sonido</a>
    </nav>

    <h1>Audios: <?php echo htmlspecialchars($categoriaSeleccionada); ?></h1>

    <div id="audio-list" class="sonidos">
        <?php foreach ($audios as $audio): ?>
            <div class="audio-item">
                <p><?php echo htmlspecialchars($audio->getNombreArchivo()); ?></p>
                <audio id="audio-<?php echo $audio->getId(); ?>" class="audio">
                    <source src="../uploads/<?php echo basename($audio->getRutaArchivo()); ?>" type="audio/mpeg">
                    Tu navegador no soporta el elemento de audio.
                </audio>
                <input class="btn" type="button" value="Play" data-audio-id="<?php echo $audio->getId(); ?>">
                <a href="Editar.php?id=<?php echo $audio->getId(); ?>&ruta=<?php echo urlencode($audio->getRutaArchivo()); ?>">Editar</a>
                <a href="Borrar.php?id=<?php echo $audio->getId(); ?>">Borrar</a>
            </div>
        <?php endforeach; ?>
    </div>

    <script src="../js/main.js"></script>
    
</body>
</html>