<?php include("db.php"); ?>

<?php
$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM productos WHERE id=$id");
$producto = $resultado->fetch_assoc();

if ($_POST) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];

    if (!empty($_FILES['imagen']['name'])) {
        $imagen = $_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/" . $imagen);
        $conexion->query("UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio', categoria='$categoria', imagen='$imagen' WHERE id=$id");
    } else {
        $conexion->query("UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio', categoria='$categoria' WHERE id=$id");
    }
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Editar producto</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required>
        <textarea name="descripcion"><?php echo $producto['descripcion']; ?></textarea>
        <input type="number" name="precio" value="<?php echo $producto['precio']; ?>" required step="0.01">
        <input type="text" name="categoria" value="<?php echo $producto['categoria']; ?>" required>
        <input type="file" name="imagen">
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>
