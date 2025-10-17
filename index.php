<?php include("includes/db.php"); ?>
<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PET FRESH</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <header>
			<div class="container-navbar">
				<nav class="navbar container">
					<div class="logo">
				<img src="img/logo.png" alt="logo" class="logo">
					</div>		
					<i class="fa-solid fa-bars"></i>
					<ul class="menu">
						<a href="#INICIO">INICIO</a>
						<a href="#PRODUCTOS">PRODUCTOS</a>
						<a href="#NOSOTROS">NOSOTROS</a>
						<a href="#CONTACTOS">CONTACTOS</a>
					</ul>
					<div class="container-user"></div>
						<i class="fa-solid fa-user"></i>
						<i class="fa-solid fa-basket-shopping"></i>
						<div class="content-shopping-cart">
						    <div class="top-bar">
        <a href="agregar.php" class="btn">Agregar producto</a>
        <a href="carrito.php" class="btn carrito">🛒 Ver carrito 
            (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)
        </a>
    </div>
						</div>
					
					
				</nav>
			</div>
			</div>
		</header>

<section class="hero">
        <div class="hero-text">
            <h1>Todos necesitan un <span>amigo</span> en su vida 🐾</h1>
            <p>Cuida y consiente a tus mascotas con nuestros jabones y fragancias naturales.  
               En <strong>Pet Fresh</strong> encontrarás lo mejor para su bienestar.</p>
            <a href="#PRODUCTOS" class="btn btn-primary">Ver productos</a>
        </div>
        <div class="hero-img">
        <img src="img\Rectangle 6.png" alt="Perro y gato felices">
        </div>
    </section>
    <section id="PRODUCTOS" class="productos">
 <h2>Productos</h2>
    <!-- Filtro por categoría -->
    <form method="GET" class="filtro">
        <select name="categoria">
            <option value="">Todas las categorías</option>
            <option value="jabón">Jabones</option>
            <option value="fragancia">Fragancias</option>
            <option value="otro">Otros</option>
        </select>
        <button type="submit" class="btn">Filtrar</button>
    </form>

    <div class="contenedor">
        <?php
        $categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';
        $query = "SELECT * FROM productos";
        if (!empty($categoria)) {
            $query .= " WHERE categoria = '$categoria'";
        }
        $resultado = $conexion->query($query);

        while ($fila = $resultado->fetch_assoc()) { ?>
            <div class="tarjeta">
                <img src="uploads/<?php echo $fila['imagen']; ?>" alt="<?php echo $fila['nombre']; ?>">
                <h3><?php echo $fila['nombre']; ?></h3>
                <p><?php echo $fila['descripcion']; ?></p>
                <p><strong>$<?php echo $fila['precio']; ?></strong></p>
                <form action="carrito.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                    <input type="hidden" name="nombre" value="<?php echo $fila['nombre']; ?>">
                    <input type="hidden" name="precio" value="<?php echo $fila['precio']; ?>">
                    <button type="submit" name="agregar" class="btn">Agregar al carrito 🛍️</button>
                </form>
                <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn">Editar</a>
                <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="btn eliminar" onclick="return confirmar()">Eliminar</a>
            </div>
        <?php } ?>
        </section>
        <section class="carousel">
  <div class="carousel-container">
    <div class="slide active">
      <img src="img\hola.webp" alt="Mascotas felices">
      <div class="caption">
        <h2>¡Cuida a tu mejor amigo!</h2>
        <p>Descubre nuestros productos naturales para su bienestar 🐾</p>
        <a href="#PRODUCTOS" class="btn">Ver productos</a>
      </div>
    </div>

    <div class="slide">
      <img src="img\360_F_961236804_xCNhcseL2wIWyJgUnmTX4aSDWNOl4BvI.jpg" alt="Perro corriendo">
     
    </div>

    <div class="slide">
      <img src="img\360_F_535713376_F10In0XLEXIqcVRFAQXIaLJ8RDvL5ynr.jpg" alt="Gato elegante">
      <div class="caption">
        <h2>Ellos merecen lo mejor</h2>
        <p>Productos naturales y seguros para tus mascotas 💕</p>
        <a href="#NOSOTROS" class="btn">Conócenos</a>
      </div>
    </div>
  </div>

  <!-- Botones de navegación -->
  <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
  <button class="next" onclick="moveSlide(1)">&#10095;</button>
</section>
<section id="NOSOTROS" class="nosotros">
  <div class="nosotros-contenedor">
    <div class="nosotros-texto">
      <h2>Sobre <span>Nosotros</span></h2>
      <p>
        En <strong>Pet Fresh</strong> creemos que las mascotas son parte de la familia 🐾.  
        Por eso elaboramos productos naturales, seguros y llenos de amor para su bienestar.  
        Cada jabón, fragancia y accesorio está pensado para cuidar su piel, su pelaje  
        y mantenerlos siempre felices, frescos y saludables.
      </p>

      <p>
        Nuestro compromiso es ofrecerte la mejor calidad y un servicio cercano,  
        para que tú y tu mejor amigo disfruten juntos cada momento 💕.
      </p>

      <a href="#PRODUCTOS" class="btn-nosotros">Ver productos</a>
    </div>

    <div class="nosotros-imagen">
      <img src="img/animal.png" alt="Equipo Pet Fresh con mascotas">
    </div>
  </div>
</section>
   <section id="CONTACTO" class="contacto">
 <h2>Contactanos</h2>
    </div>
<?php include("includes/footer.php"); ?>
</section>
    <script src="script.js"></script>
</body>
</html>