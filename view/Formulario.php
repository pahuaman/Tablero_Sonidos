<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Audio</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="../css/style.css">
    
    <!-- Font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- Link JQuery -->
    <script src="../js/jquery-3.3.1.js"></script>

</head>
<body>

    <div class="form-container">

        <h2>Nuevo Audio</h2>

        <form action="../controller/subir_audio.php" method="post" enctype="multipart/form-data" name="form1">
            <!-- Nombre del audio -->
            <label for="nombre">Nombre del audio:</label>
            <input type="text" name="nombre" id="nombre" placeholder="Ingresa el nombre del archivo" required><br><br>

            <!-- Selección de archivo -->
            <label for="audio">Selecciona un archivo de audio (.mp3):</label>
            <input type="file" name="audio" id="audio" accept=".mp3" required><br><br>

            <!-- Selección de categoría -->
            <label for="categoria">Selecciona una categoría:</label>
            <select name="categoria" id="categoria" required>
                <option value="">--Selecciona categoría--</option>
                <option value="Nimu">Nimu</option>
                <option value="Solem">Solem</option>
                <option value="Pato">Pato</option>
                <option value="Varios">Varios</option>
            </select><br><br>

            <input type="submit" value="Subir Audio">

        </form>

        <nav>
            <a href="../index.php">Regresar al menu principal</a>
            <!--a href="view/Formulario.php">Añadir nuevo sonido</a-->
        </nav>

    </div>

    <!-- Link main.js -->
    <script src="../js/main.js"></script>

</body>
</html>