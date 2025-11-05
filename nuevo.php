<?php include('session_check.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto - Day-Fresh</title>
    <link rel="icon" type="image/png" href="logo.PNG">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="nuevo.css">
</head>
<body>

<!-- 🎥 VIDEO DE FONDO -->
<video autoplay muted loop id="bg-video">
    <source src="Fondos/fondo.mp4" type="video/mp4">
</video>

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

<main>
    <section class="formulario-seccion container mt-5 p-4 rounded">
        <h2 class="text-center mb-4">Agregar un nuevo producto</h2>

        <form id="productForm" enctype="multipart/form-data" method="POST" action="nuevo_backend.php" class="formulario">
            <div class="mb-3">
                <label for="producto" class="form-label fw-bold">Tipo de Producto</label>
                <select class="form-select" id="producto" name="producto" required>
                    <option value="Desinfectante">Desinfectante</option>
                    <option value="Jabón">Jabón</option>
                    <option value="Cera">Cera</option>
                    <option value="Cloro">Cloro</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="mb-3" id="nuevoProductoContainer" style="display: none;">
                <label for="nuevoProducto" class="form-label fw-bold">Ingrese el nuevo producto</label>
                <input type="text" class="form-control" id="nuevoProducto" name="nuevoProducto">
            </div>

            <div class="mb-3">
                <label for="aroma" class="form-label fw-bold">Aroma</label>
                <input type="text" class="form-control" id="aroma" name="aroma">
            </div>

            <div class="mb-3">
                <label for="existencia" class="form-label fw-bold">Existencia</label>
                <select class="form-select" id="existencia" name="existencia" required>
                    <option value="Siempre existente">Siempre existente</option>
                    <option value="Producto por tiempo limitado">Producto por tiempo limitado</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label fw-bold">Precio (Q)</label>
                <input type="number" class="form-control" id="precio" name="precio" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label fw-bold">Imagen del Producto</label>
                <input type="file" id="imagen" name="imagen" class="form-control" accept="image/*" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn-guardar">Guardar Producto</button>
            </div>
        </form>
    </section>

    <section class="tabla-seccion container mt-5 p-4 rounded">
        <h2 class="text-center mb-4">Productos existentes</h2>
        <div class="tabla-contenedor">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Aroma</th>
                        <th>Existencia</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'conexion.php';
                    $result = $conn->query("SELECT * FROM productos ORDER BY fecha_registro DESC");
                    while ($row = $result->fetch_assoc()) {
                        $estadoBoton = $row['estado'] === 'habilitado' ? 'Inhabilitar' : 'Habilitar';
                        $nuevoEstado = $row['estado'] === 'habilitado' ? 'inhabilitado' : 'habilitado';
                        echo "
                        <tr>
                            <td>{$row['producto']}</td>
                            <td>{$row['aroma']}</td>
                            <td>{$row['existencia']}</td>
                            <td>Q{$row['precio']}</td>
                            <td><img src='{$row['imagen']}' class='imagen-producto'></td>
                            <td>{$row['estado']}</td>
                            <td>
                                <form action='nuevo_backend.php' method='POST' style='display:inline'>
                                    <input type='hidden' name='delete_id' value='{$row['id_producto']}'>
                                    <button class='btn-eliminar' type='submit'>Eliminar</button>
                                </form>

                                <form action='nuevo_backend.php' method='POST' style='display:inline'>
                                    <input type='hidden' name='toggle_id' value='{$row['id_producto']}'>
                                    <input type='hidden' name='nuevo_estado' value='{$nuevoEstado}'>
                                    <button class='btn-toggle' type='submit'>{$estadoBoton}</button>
                                </form>

                                <form action='actualizar_producto.php' method='GET' style='display:inline'>
                                    <input type='hidden' name='id' value='{$row['id_producto']}'>
                                    <button class='btn-actualizar' type='submit'>Actualizar</button>
                                </form>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer>
    <div class="footer-bottom">
        <p>&copy; 2019 - 2025 Day-Fresh. Todos los derechos reservados.</p>
    </div>
</footer>

<script>
const productoSelect = document.getElementById('producto');
const nuevoProductoContainer = document.getElementById('nuevoProductoContainer');
productoSelect.addEventListener('change', () => {
    nuevoProductoContainer.style.display = (productoSelect.value === 'Otro') ? 'block' : 'none';
});
function confirmarLogout() {
    return confirm("¿Seguro que deseas cerrar sesión?");
}
</script>

</body>
</html>
