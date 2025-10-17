<?php
session_start();

// Agregar al carrito
if (isset($_POST['agregar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    $producto = [
        'id' => $id,
        'nombre' => $nombre,
        'precio' => $precio
    ];

    $_SESSION['carrito'][$id] = $producto;
    header("Location: carrito.php");
    exit;
}

// Eliminar un producto
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
    header("Location: carrito.php");
    exit;
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de compras - Burbuja Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🛒 Carrito de compras</h1>
    <a href="index.php" class="btn">← Volver a la tienda</a>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['carrito'] as $item):
                    $total += $item['precio'];
                ?>
                    <tr>
                        <td><?php echo $item['nombre']; ?></td>
                        <td>$<?php echo number_format($item['precio'], 2); ?></td>
                        <td><a href="?eliminar=<?php echo $item['id']; ?>" class="btn eliminar" onclick="return confirmar()">Eliminar</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Total: $<?php echo number_format($total, 2); ?></h3>
        <a href="?vaciar=1" class="btn eliminar" onclick="return confirmar()">Vaciar carrito</a>
        <button class="btn comprar" onclick="alert('Gracias por tu compra 🐾💖')">Finalizar compra</button>
    <?php else: ?>
        <p>Tu carrito está vacío 🐕🐈</p>
    <?php endif; ?>
</body>
</html>