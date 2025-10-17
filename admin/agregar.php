<?php include("includes/db.php"); ?>
<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];

    $imagen = $_FILES['imagen']['name'];
    $ruta = "uploads/" . basename($imagen);
    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

    $conexion->query("INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) 
                      VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$imagen')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Agregar nuevo producto</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <textarea name="descripcion" placeholder="Descripción"></textarea>
        <input type="number" name="precio" placeholder="Precio" required step="0.01">
        <input type="text" name="categoria" placeholder="Categoría (jabón, fragancia...)" required>
        <input type="file" name="imagen" required>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>
