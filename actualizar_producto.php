<?php
include 'conexion.php';

// Verificar que se recibió el ID
if (!isset($_GET['id'])) {
    die("❌ ID de producto no especificado.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM productos WHERE id_producto = $id");

if ($result->num_rows === 0) {
    die("❌ Producto no encontrado.");
}

$producto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="logo.PNG">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4 text-primary">Actualizar Producto</h2>

    <form action="guardar_actualizacion.php" method="POST" enctype="multipart/form-data" class="border p-4 bg-white rounded shadow-sm">
        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

        <div class="mb-3">
            <label class="form-label">Tipo de Producto</label>
            <input type="text" class="form-control" name="producto" value="<?php echo $producto['producto']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Aroma</label>
            <input type="text" class="form-control" name="aroma" value="<?php echo $producto['aroma']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Existencia</label>
            <input type="text" class="form-control" name="existencia" value="<?php echo $producto['existencia']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" class="form-control" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen Actual</label><br>
            <img src="<?php echo $producto['imagen']; ?>" width="150">
        </div>

        <div class="mb-3">
            <label class="form-label">Nueva Imagen (opcional)</label>
            <input type="file" class="form-control" name="imagen" accept="image/*">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success px-4">Guardar Cambios</button>
            <a href="nuevo.php" class="btn btn-secondary px-4">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>
