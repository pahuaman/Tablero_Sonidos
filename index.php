<?php
    
    require_once 'model/Conectar.php';
    require_once 'model/ManejoObjeto.php';

    $db          = new Conectar();
    $conexion    = $db->conexion();
    $gestorAudio = new ManejoObjeto($conexion);

    // Paginación
    $tam          = 10; // Número de audios por página
    $pagina       = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $totalAudios  = $gestorAudio->contarAudios();
    $totalPaginas = ceil($totalAudios / $tam);

    // Calcular el inicio de la paginación
    $desde  = ($pagina - 1) * $tam;
    $audios = $gestorAudio->getContenido($desde, $tam);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    
    <title>Tablero de Sonidos</title>
    
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <script src="js/jquery-3.3.1.js"></script>

</head>
<body>

    <!-- Banner superior -->
    <div class="banner">
        <img src="img/frente2.jpg" alt="Portada Tablero de Sonidos">
    </div>

    <!-- Menú de navegación -->
    <nav class="botons">
        <a href="view/MostrarAudios.php?categoria=Todos">Mostrar todos</a>
        <a href="view/MostrarAudios.php?categoria=Nimu">Filtrar Nimu</a>
        <a href="view/MostrarAudios.php?categoria=Solem">Filtrar Solem</a>
        <a href="view/MostrarAudios.php?categoria=Pato">Filtrar Pato</a>
        <a href="view/MostrarAudios.php?categoria=Varios">Filtrar Varios</a>
        <a href="view/Formulario.php">Añadir nuevo sonido</a>
    </nav>

    <h1>Tablero de Sonidos</h1>

    <!-- Lista de audios -->
    <div id="audio-list" class="sonidos">
        <?php if (!empty($audios)): ?>
            <?php foreach ($audios as $audio): ?>
                <div class="audio-item">
                    <p><?php echo htmlspecialchars($audio->getNombreArchivo()); ?></p>
                    <audio id="audio-<?php echo $audio->getId(); ?>" class="audio">
                        <source src="uploads/<?php echo basename($audio->getRutaArchivo()); ?>" type="audio/mpeg">
                        Tu navegador no soporta el elemento de audio.
                    </audio>
                    <input class="btn" type="button" value="Play" data-audio-id="<?php echo $audio->getId(); ?>">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay audios para mostrar.</p>
        <?php endif; ?>
    </div>

    <!-- Paginación -->
    <div class="pag">
        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <a href="index.php?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>

    <!-- Script main.js -->
    <script src="js/main.js"></script>

</body>
</html>