<?php
include('session_check.php');
include 'conexion.php';

$sql = "SELECT * FROM pedidos ORDER BY fecha_pedido DESC";
$result = $conn->query($sql);
$pedidos = [];

while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Pedidos | Day-Fresh</title>
    <link rel="icon" type="image/png" href="logo.PNG">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="mostrar_pedidos.css">
</head>
<body>

<!-- 🎥 VIDEO DE FONDO -->
<video autoplay muted loop id="bg-video">
    <source src="Fondos/fondo.mp4" type="video/mp4">
</video>

<!-- 🔹 NAVBAR -->
<header>
    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="logo">
            <img src="day-fresh 4.png" alt="Logo">
        </div>
        <h1 class="mx-auto text-center">Administradores</h1>
        <ul class="d-flex list-unstyled mb-0">
            <li class="ms-3"><a href="mostrar_pedidos.php">Registro de pedidos</a></li>
            <li class="ms-3"><a href="nuevo.php">Nuevo Producto</a></li>
            <li class="ms-3"><a href="admin_usuarios.php" class="active">Administradores</a></li>
            <li class="ms-3">
                <form action="logout.php" method="POST" onsubmit="return confirmarLogout();">
                    <button type="submit" class="btn btn-danger btn-sm">Cerrar sesión</button>
                </form>
            </li>
        </ul>
    </nav>
</header>

<!-- 📋 CONTENIDO PRINCIPAL -->
<main>
    <section class="pedidos-seccion container mt-5 p-4 rounded">
        <h2 class="text-center mb-4">Selecciona un pedido para ver sus detalles</h2>

        <label for="selectPedido" class="titulo-select">Selecciona un Pedido:</label>
        <select id="selectPedido" class="form-select mb-4">
            <option value="">-- Selecciona un pedido --</option>
            <?php foreach ($pedidos as $p): ?>
                <option value="<?= $p['id_pedido'] ?>">
                    Pedido N° <?= $p['id_pedido'] ?> - <?= htmlspecialchars($p['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div id="detallePedido" class="detalle-pedido" style="display:none;">
            <h3 class="text-center mb-4">Detalles del Pedido</h3>

            <div class="campo"><label>ID Pedido:</label><input type="text" id="id_pedido" readonly></div>
            <div class="campo"><label>ID Productos:</label><input type="text" id="ids_productos" readonly></div>
            <div class="campo"><label>Productos:</label><textarea id="nombres_productos" readonly></textarea></div>
            <div class="campo"><label>Subtotal:</label><input type="text" id="subtotal" readonly></div>
            <div class="campo"><label>Total Final:</label><input type="text" id="total" readonly></div>
            <div class="campo"><label>Nombre Cliente:</label><input type="text" id="nombre" readonly></div>
            <div class="campo"><label>Teléfono:</label><input type="text" id="telefono" readonly></div>
            <div class="campo"><label>Municipio:</label><input type="text" id="municipio" readonly></div>
            <div class="campo"><label>Dirección:</label><input type="text" id="direccion" readonly></div>
            <div class="campo"><label>Tipo Cliente:</label><input type="text" id="tipo_cliente" readonly></div>
            <div class="campo"><label>Fecha Pedido:</label><input type="text" id="fecha_pedido" readonly></div>

            <div class="text-center">
                <a id="btnFactura" href="#" target="_blank" class="btn-factura">🧾 Ver Factura</a>
            </div>
        </div>
    </section>
</main>

<!-- 🔹 FOOTER -->
<footer>
    <div class="footer-bottom">
        <p>&copy; 2019 - 2025 Day-Fresh. Todos los derechos reservados.</p>
    </div>
</footer>

<script>
const pedidos = <?= json_encode($pedidos) ?>;

document.getElementById('selectPedido').addEventListener('change', function() {
    const id = this.value;
    const detalle = document.getElementById('detallePedido');

    if (!id) {
        detalle.style.display = 'none';
        return;
    }

    const pedido = pedidos.find(p => p.id_pedido === id);
    if (!pedido) return;

    const productos = JSON.parse(pedido.productos);
    let ids = [];
    let nombres = [];
    let subtotalTotal = 0;

    productos.forEach(p => {
        ids.push(p.id);
        nombres.push(`${p.nombre} (${p.cantidad} u.)`);
        subtotalTotal += p.precio * p.cantidad;
    });

    document.getElementById('id_pedido').value = pedido.id_pedido;
    document.getElementById('ids_productos').value = ids.join(', ');
    document.getElementById('nombres_productos').value = nombres.join('\n');
    document.getElementById('subtotal').value = 'Q' + subtotalTotal.toFixed(2);
    document.getElementById('total').value = 'Q' + parseFloat(pedido.total).toFixed(2);
    document.getElementById('nombre').value = pedido.nombre;
    document.getElementById('telefono').value = pedido.telefono;
    document.getElementById('municipio').value = pedido.municipio;
    document.getElementById('direccion').value = pedido.direccion;
    document.getElementById('tipo_cliente').value = pedido.tipo_cliente;
    document.getElementById('fecha_pedido').value = pedido.fecha_pedido;

    document.getElementById('btnFactura').href = `factura.php?id_pedido=${pedido.id_pedido}`;
    detalle.style.display = 'block';
});

function confirmarLogout() {
    return confirm("¿Seguro que deseas cerrar sesión?");
}
</script>

</body>
</html>
