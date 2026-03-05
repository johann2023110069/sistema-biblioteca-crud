<?php
require 'includes/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM libros WHERE id = $id";
$resultado = mysqli_query($conexion, $query);
$libro = mysqli_fetch_assoc($resultado);

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $anio = $_POST['anio'];
    $genero = $_POST['genero'];
    $editorial = $_POST['editorial'];
    $isbn = $_POST['isbn'];
    $numero_paginas = $_POST['numero_paginas'];
    $idioma = $_POST['idioma'];
    $disponibilidad = $_POST['disponibilidad'];

    if(!preg_match('/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/', $autor)){
        $errores[] = "El autor solo debe contener letras y espacios.";
    }

    if($numero_paginas < 1 || $numero_paginas > 5000){
        $errores[] = "El número de páginas debe ser entre 1 y 5000.";
    }

    if(empty($errores)){

        $update = "UPDATE libros SET 
                    titulo='$titulo',
                    autor='$autor',
                    anio_publicacion='$anio',
                    genero='$genero',
                    editorial='$editorial',
                    isbn='$isbn',
                    numero_paginas='$numero_paginas',
                    idioma='$idioma',
                    disponibilidad='$disponibilidad'
                   WHERE id=$id";

        mysqli_query($conexion, $update);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Libro</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>

<h1>Editar Libro 📘</h1>

<?php if(!empty($errores)): ?>
    <div style="color:red;">
        <?php foreach($errores as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <input type="text" name="titulo" value="<?php echo $libro['titulo']; ?>" required>
    <input type="text" name="autor" value="<?php echo $libro['autor']; ?>" required>
    <input type="number" name="anio" value="<?php echo $libro['anio_publicacion']; ?>" required>

    <input type="text" name="genero" value="<?php echo $libro['genero']; ?>" required>
    <input type="text" name="editorial" value="<?php echo $libro['editorial']; ?>" required>
    <input type="text" name="isbn" value="<?php echo $libro['isbn']; ?>" required>
    <input type="number" name="numero_paginas" value="<?php echo $libro['numero_paginas']; ?>" required>
    <input type="text" name="idioma" value="<?php echo $libro['idioma']; ?>" required>

    <label>Disponibilidad:</label>
    <select name="disponibilidad">
        <option value="1" <?php if($libro['disponibilidad'] == 1) echo "selected"; ?>>Disponible</option>
        <option value="0" <?php if($libro['disponibilidad'] == 0) echo "selected"; ?>>No disponible</option>
    </select>

    <button type="submit">Actualizar</button>
</form>

<script src="build/js/validations.js"></script>

</body>
</html>