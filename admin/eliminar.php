<?php include("db.php"); ?>

<?php
$id = $_GET['id'];
$conexion->query("DELETE FROM productos WHERE id=$id");
header("Location: index.php");
?>
