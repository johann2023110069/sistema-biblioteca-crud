<?php
require 'includes/database.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $genero = trim($_POST['genero']);
    $editorial = trim($_POST['editorial']);
    $isbn = trim($_POST['isbn']);
    $anio = trim($_POST['anio']);
    $numero_paginas = trim($_POST['numero_paginas']);
    $idioma = trim($_POST['idioma']);
    $disponibilidad = $_POST['disponibilidad'];

    // VALIDACIONES

    if(strlen($titulo) < 4){
        $errores[] = "El título debe tener al menos 4 caracteres.";
    }

    if(strlen($autor) < 4){
        $errores[] = "El autor debe tener al menos 4 caracteres.";
    }

    if(!preg_match('/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/', $autor)){
    $errores[] = "El autor solo debe contener letras y espacios.";
}

    if(strlen($editorial) < 4){
        $errores[] = "La editorial debe tener al menos 4 caracteres.";
    }

    if(!preg_match('/^[0-9]{4}$/', $anio)){
        $errores[] = "El año debe tener exactamente 4 dígitos.";
    }

    if($numero_paginas < 1 || $numero_paginas > 5000){
        $errores[] = "El número de páginas debe ser entre 1 y 5000.";
    }

    // Si no hay errores, insertar
    if(empty($errores)){

        $query = "INSERT INTO libros 
(titulo, autor, genero, editorial, isbn, anio_publicacion, numero_paginas, idioma, disponibilidad)
VALUES 
('$titulo','$autor','$genero','$editorial','$isbn','$anio','$numero_paginas','$idioma','$disponibilidad')";

        mysqli_query($conexion, $query);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Libro</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card shadow-lg rounded-4 border-0">
<div class="card-body p-4">

<h2 class="mb-4 text-primary">Agregar Nuevo Libro 📘</h2>

<?php if(!empty($errores)): ?>
<div class="alert alert-danger">
    <?php foreach($errores as $error): ?>
        <div><?= $error; ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<input type="text" name="titulo" class="form-control" placeholder="Título" required>
</div>

<div class="mb-3">
<input type="text" name="autor" class="form-control" placeholder="Autor" required>
</div>

<div class="mb-3">
<input type="text" name="genero" class="form-control" placeholder="Género" required>
</div>

<div class="mb-3">
<input type="text" name="editorial" class="form-control" placeholder="Editorial" required>
</div>

<div class="mb-3">
<input type="text" name="isbn" class="form-control" placeholder="ISBN" required>
</div>

<div class="mb-3">
<input type="number" name="anio" class="form-control" placeholder="Año (4 dígitos)" required>
</div>

<div class="mb-3">
<input type="number" name="numero_paginas" class="form-control" placeholder="Número de páginas (máx 5000)" required>
</div>

<div class="mb-3">
<input type="text" name="idioma" class="form-control" placeholder="Idioma" required>
</div>

<div class="mb-3">
<select name="disponibilidad" class="form-select">
<option value="1">Disponible</option>
<option value="0">No disponible</option>
</select>
</div>

<button type="submit" class="btn btn-success">Guardar Libro</button>
<a href="index.php" class="btn btn-secondary">Volver</a>

</form>

</div>
</div>
</div>

</body>
</html>