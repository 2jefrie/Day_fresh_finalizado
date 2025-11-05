<?php
include 'conexion.php';

// ✅ Verificar conexión
if (!$conn) {
    die("❌ Error de conexión a la base de datos: " . mysqli_connect_error());
}

// ✅ Cargar productos habilitados
$query = "SELECT * FROM productos WHERE estado = 'habilitado' ORDER BY fecha_registro DESC";
$result = $conn->query($query);

$productos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos - Day-Fresh</title>
    <link rel="icon" type="image/png" href="logo.PNG">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="catalogo.css">
    <script src="https://kit.fontawesome.com/a2b3c4d5f6.js" crossorigin="anonymous"></script>
</head>
<body>

<!-- 🎥 VIDEO DE FONDO -->
<video autoplay muted loop id="bg-video">
    <source src="Fondos/fondo.mp4" type="video/mp4">
</video>

<!-- ==== NAVBAR ==== -->
<header>
    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="logo">
            <img src="day-fresh 4.png" alt="Logo">
        </div>
        <h1 class="mx-auto text-center">Catálogo de Productos</h1>
        <ul class="d-flex list-unstyled mb-0">
            <li class="ms-3"><a href="index.html">Inicio</a></li>
            <li class="ms-3"><a href="catalogo.php" class="active">Catálogo</a></li>
            <li class="ms-3"><a href="carrito.html">Carrito</a></li>
        </ul>
    </nav>

    <div class="d-flex justify-content-center mt-3">
        <input type="text" id="searchInput" class="form-control w-50" placeholder="Buscar productos..." aria-label="Buscar productos">
    </div>
</header>

<!-- ==== CATÁLOGO ==== -->
<main>
    <section id="catalog" class="container py-5">
        <div id="productosContainer" class="row row-cols-1 row-cols-md-4 g-3">
            <?php if (!empty($productos)) : ?>
                <?php foreach ($productos as $row) : ?>
                    <?php $imagen = !empty($row['imagen']) ? $row['imagen'] : 'sin-imagen.png'; ?>
                    <div class="col product-item">
                        <div class="product-card h-100 d-flex flex-column justify-content-between">
                            <img src="<?= $imagen ?>" alt="<?= htmlspecialchars($row['producto']) ?>" class="card-img-top">
                            <div class="card-body">
                                <h3 class="card-title"><?= htmlspecialchars($row['producto']) ?> - <?= htmlspecialchars($row['aroma']) ?></h3>
                                <p class="price">Q<?= htmlspecialchars($row['precio']) ?></p>
                                <p class="stock">Disponibles: <?= htmlspecialchars($row['existencia']) ?></p>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <button class="btn btn-primary w-100 add-to-cart" 
                                    data-id="<?= $row['id_producto'] ?>"
                                    data-name="<?= htmlspecialchars($row['producto']) ?> - <?= htmlspecialchars($row['aroma']) ?>"
                                    data-price="<?= $row['precio'] ?>"
                                    data-image="<?= $imagen ?>">
                                    <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-center text-light fs-5">No hay productos disponibles actualmente.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- ==== FOOTER ==== -->
<footer>
    <div class="footer-content">
        <div class="footer-section about">
            <h2><i class="fa-solid fa-leaf"></i> Sobre Nosotros</h2>
            <p>Day-Fresh es una empresa guatemalteca dedicada a la elaboración y distribución de productos de limpieza de alta calidad. Fundada en 2019, buscamos mejorar la higiene y bienestar de los hogares.</p>
        </div>
        <div class="footer-section info">
            <h2><i class="fa-solid fa-phone"></i> Contacto</h2>
            <p><strong>Teléfono:</strong> +502 4185 6528</p>
            <p><i class="fa-solid fa-location-dot"></i> Quetzaltenango, Guatemala</p>
        </div>
        <div class="footer-section mission">
            <h2><i class="fa-solid fa-bullseye"></i> Misión</h2>
            <p>Ofrecer productos de limpieza eficientes y accesibles que promuevan la salud, higiene y satisfacción de nuestros clientes en todo el país.</p>
        </div>
        <div class="footer-section vision">
            <h2><i class="fa-solid fa-eye"></i> Visión</h2>
            <p>Ser reconocidos como una empresa líder en productos de limpieza en Guatemala, destacando por nuestra calidad, responsabilidad ambiental y servicio al cliente.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2019 - 2025 Day-Fresh. Todos los derechos reservados.</p>
    </div>
</footer>

<!-- ==== SCRIPTS ==== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const productItems = document.querySelectorAll(".product-item");

    // 🔍 Búsqueda en tiempo real
    searchInput.addEventListener("input", () => {
        const term = searchInput.value.toLowerCase().trim();

        productItems.forEach(item => {
            const name = item.querySelector(".card-title").textContent.toLowerCase();
            item.style.display = name.includes(term) ? "block" : "none";
        });
    });

    // 🛒 Función para agregar al carrito
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', e => {
            const product = {
                id: button.dataset.id,
                nombre: button.dataset.name,
                precio: parseFloat(button.dataset.price),
                imagen: button.dataset.image,
                cantidad: 1
            };

            let carrito = JSON.parse(localStorage.getItem('cart')) || [];
            const existente = carrito.find(p => p.id === product.id);

            if (existente) {
                existente.cantidad += 1;
            } else {
                carrito.push(product);
            }

            localStorage.setItem('cart', JSON.stringify(carrito));
            alert(`🛒 ${product.nombre} agregado al carrito.`);
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
