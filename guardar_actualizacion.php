<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_producto']);
    $producto = $_POST['producto'];
    $aroma = $_POST['aroma'];
    $existencia = $_POST['existencia'];
    $precio = floatval($_POST['precio']);
    $rutaImagen = '';

    // Subir nueva imagen (si se eligió una)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $nombreArchivo = basename($_FILES['imagen']['name']);
        $rutaImagen = $directorio . time() . "_" . $nombreArchivo;

        move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen);
    } else {
        // Mantener imagen actual si no se subió una nueva
        $consulta = $conn->query("SELECT imagen FROM productos WHERE id_producto = $id");
        $fila = $consulta->fetch_assoc();
        $rutaImagen = $fila['imagen'];
    }

    // Actualizar datos
    $query = "UPDATE productos 
              SET producto = ?, aroma = ?, existencia = ?, precio = ?, imagen = ? 
              WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssisi", $producto, $aroma, $existencia, $precio, $rutaImagen, $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('✅ Producto actualizado correctamente.');
            window.location.href = 'nuevo.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Error al actualizar el producto.');
            window.location.href = 'nuevo.php';
        </script>";
    }

    $stmt->close();
}
$conn->close();
?>
