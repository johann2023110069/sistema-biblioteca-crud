<?php
require 'includes/database.php';

if(isset($_POST['id'])){

    $id = intval($_POST['id']); // lo convertimos a número por seguridad

    $query = "DELETE FROM libros WHERE id = $id";
    mysqli_query($conexion, $query);
}

header("Location: index.php");
exit;