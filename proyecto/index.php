<?php
require 'includes/database.php';

// BUSCADOR
$busqueda = "";

if(isset($_GET['busqueda'])){
    $busqueda = mysqli_real_escape_string($conexion, $_GET['busqueda']);
    $query = "SELECT * FROM libros 
              WHERE titulo LIKE '%$busqueda%' 
              OR autor LIKE '%$busqueda%'";
} else {
    $query = "SELECT * FROM libros";
}

$resultado = mysqli_query($conexion, $query);
$total_libros = mysqli_num_rows($resultado);

// ESTADISTICAS
$query_disponibles = "SELECT COUNT(*) as total FROM libros WHERE disponibilidad = 1";
$res_disponibles = mysqli_query($conexion, $query_disponibles);
$disponibles = mysqli_fetch_assoc($res_disponibles)['total'];

$query_no_disponibles = "SELECT COUNT(*) as total FROM libros WHERE disponibilidad = 0";
$res_no_disponibles = mysqli_query($conexion, $query_no_disponibles);
$no_disponibles = mysqli_fetch_assoc($res_no_disponibles)['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema de Biblioteca</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
<div class="container">
<span class="navbar-brand fw-bold">📚 Sistema de Biblioteca</span>
</div>
</nav>

<div class="container mt-5">

<div class="card shadow-lg rounded-4 border-0">
<div class="card-body p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
<h2 class="mb-0">Listado de Libros</h2>
<a href="create.php" class="btn btn-success">
+ Agregar Libro
</a>
</div>

<!-- BUSCADOR -->
<form method="GET" class="mb-4">
<div class="input-group">
<input type="text" name="busqueda" class="form-control" placeholder="Buscar por título o autor..." value="<?= $busqueda ?>">
<button class="btn btn-primary">Buscar</button>
<a href="index.php" class="btn btn-secondary">Limpiar</a>
</div>
</form>

<!-- CONTADOR Y ESTADISTICAS -->
<div class="row text-center mb-4">

<div class="col-md-4">
<div class="card bg-dark text-white shadow">
<div class="card-body">
<h5>Total de Libros</h5>
<h3><?= $total_libros ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white shadow">
<div class="card-body">
<h5>Disponibles</h5>
<h3><?= $disponibles ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-danger text-white shadow">
<div class="card-body">
<h5>No Disponibles</h5>
<h3><?= $no_disponibles ?></h3>
</div>
</div>
</div>

</div>

<div class="table-responsive">
<table class="table table-hover align-middle text-center">
<thead class="table-dark">
<tr>
<th>Título</th>
<th>Autor</th>
<th>Género</th>
<th>Editorial</th>
<th>ISBN</th>
<th>Año</th>
<th>Páginas</th>
<th>Idioma</th>
<th>Fecha Registro</th>
<th>Disponible</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>

<?php while($libro = mysqli_fetch_assoc($resultado)) : ?>

<tr>
<td><?= $libro['titulo']; ?></td>
<td><?= $libro['autor']; ?></td>
<td><?= $libro['genero']; ?></td>
<td><?= $libro['editorial']; ?></td>
<td><?= $libro['isbn']; ?></td>
<td><?= $libro['anio_publicacion']; ?></td>
<td><?= $libro['numero_paginas']; ?></td>
<td><?= $libro['idioma']; ?></td>
<td><?= $libro['fecha_registro']; ?></td>

<td>
<?php if($libro['disponibilidad'] == 1): ?>
<span class="badge bg-success">Disponible</span>
<?php else: ?>
<span class="badge bg-danger">No Disponible</span>
<?php endif; ?>
</td>

<td>
<a href="editar.php?id=<?= $libro['id']; ?>" 
class="btn btn-warning btn-sm">
Editar
</a>

<form action="delete.php" method="POST" style="display:inline;">
<input type="hidden" name="id" value="<?= $libro['id']; ?>">
<button type="submit" 
class="btn btn-danger btn-sm"
onclick="return confirm('¿Seguro que deseas eliminar este libro?');">
Eliminar
</button>
</form>
</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</div>

</div>

<footer class="text-center mt-5 mb-3 text-muted">
Sistema de Gestión de Biblioteca © 2026
</footer>

</body>
</html>