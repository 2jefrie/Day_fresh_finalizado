<?php
include 'conexion.php';

$id_pedido = $_GET['id_pedido'] ?? null;
if (!$id_pedido) die("❌ No se proporcionó un ID de pedido válido.");

$sql = "SELECT * FROM pedidos WHERE id_pedido = $id_pedido";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("❌ Pedido no encontrado.");

$pedido = $result->fetch_assoc();
$productos = json_decode($pedido['productos'], true);

$subtotal = 0;
foreach ($productos as $producto) {
    $subtotal += $producto['precio'] * $producto['cantidad'];
}
$envio = 10.00;
$total = $subtotal + $envio;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura del Pedido #<?php echo $id_pedido; ?></title>
    <link rel="stylesheet" href="factura.css">
</head>
<body>
<div class="factura-container">
    <header>
        <img src="day-fresh 4.png" alt="Day-Fresh Logo" class="logo">
        <h1>Factura de Pedido</h1>
        <p><strong>Número de Pedido:</strong> #<?php echo $id_pedido; ?></p>
        <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></p>
    </header>

    <section class="cliente-info">
        <h3>Datos del Cliente</h3>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($pedido['nombre']); ?></p>
        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($pedido['telefono']); ?></p>
        <p><strong>Municipio:</strong> <?php echo htmlspecialchars($pedido['municipio']); ?></p>
        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($pedido['direccion']); ?></p>
    </section>

    <section class="productos">
        <h3>Productos Comprados</h3>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td><?php echo $p['cantidad']; ?></td>
                        <td>Q<?php echo number_format($p['precio'], 2); ?></td>
                        <td>Q<?php echo number_format($p['precio'] * $p['cantidad'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="totales">
        <p><strong>Subtotal:</strong> Q<?php echo number_format($subtotal, 2); ?></p>
        <p><strong>Envío:</strong> Q<?php echo number_format($envio, 2); ?></p>
        <p class="total"><strong>Total:</strong> Q<?php echo number_format($total, 2); ?></p>
    </section>

    <footer>
        <p>Gracias por su compra</p>
        <button onclick="window.print()">🖨️ Imprimir</button>
    </footer>
</div>
</body>
</html>
