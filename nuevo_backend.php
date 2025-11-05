<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 🔹 Eliminar producto
    if (isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        $conn->query("DELETE FROM productos WHERE id_producto = $id");
        header("Location: nuevo.php");
        exit();
    }

    // 🔹 Habilitar / Inhabilitar producto
    if (isset($_POST['toggle_id']) && isset($_POST['nuevo_estado'])) {
        $id = $_POST['toggle_id'];
        $nuevo_estado = $_POST['nuevo_estado'];
        $stmt = $conn->prepare("UPDATE productos SET estado = ? WHERE id_producto = ?");
        $stmt->bind_param("si", $nuevo_estado, $id);
        $stmt->execute();
        header("Location: nuevo.php");
        exit();
    }

    // 🔹 Insertar producto nuevo
    $producto = $_POST["producto"];
    $nuevoProducto = $_POST["nuevoProducto"] ?? "";
    $aroma = $_POST["aroma"];
    $existencia = $_POST["existencia"];
    $precio = $_POST["precio"];
    $imagen = "";

    if ($producto === "Otro" && !empty($nuevoProducto)) {
        $producto = $nuevoProducto;
    }

    if (!empty($_FILES["imagen"]["name"])) {
        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaDestino = "uploads/" . $nombreArchivo;
        if (!is_dir("uploads")) mkdir("uploads", 0777, true);
        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
            $imagen = $rutaDestino;
        }
    }

    $sql = "INSERT INTO productos (producto, aroma, existencia, precio, imagen, estado)
            VALUES (?, ?, ?, ?, ?, 'habilitado')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssds", $producto, $aroma, $existencia, $precio, $imagen);

    if ($stmt->execute()) {
        header("Location: nuevo.php?success=1");
        exit();
    } else {
        echo "Error al guardar el producto: " . $conn->error;
    }
}
?>
