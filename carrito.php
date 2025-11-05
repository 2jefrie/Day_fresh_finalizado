<?php
header("Content-Type: application/json");
include 'conexion.php';

// Verificar que el método sea POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Leer los datos del cuerpo JSON
    $data = json_decode(file_get_contents("php://input"), true);

    // Validar que se haya recibido un JSON válido
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(["success" => false, "message" => "❌ JSON inválido"]);
        exit;
    }

    // Validar campos requeridos (ahora incluye 'municipio')
    $requeridos = ["productos", "total", "direccion", "nombre", "telefono", "municipio", "tipoCliente"];
    foreach ($requeridos as $campo) {
        if (empty($data[$campo])) {
            echo json_encode(["success" => false, "message" => "⚠️ Falta el campo: $campo"]);
            exit;
        }
    }

    // Escapar y preparar los datos
    $productos = json_encode($data["productos"], JSON_UNESCAPED_UNICODE);
    $total = floatval($data["total"]);
    $direccion = $conn->real_escape_string($data["direccion"]);
    $nombre = $conn->real_escape_string($data["nombre"]);
    $telefono = $conn->real_escape_string($data["telefono"]);
    $municipio = $conn->real_escape_string($data["municipio"]);
    $tipoCliente = $conn->real_escape_string($data["tipoCliente"]);

    // Insertar en la base de datos (ahora con el campo municipio)
    $stmt = $conn->prepare("INSERT INTO pedidos (productos, total, direccion, nombre, telefono, municipio, tipo_cliente) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsssss", $productos, $total, $direccion, $nombre, $telefono, $municipio, $tipoCliente);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "✅ Pedido guardado correctamente"]);
    } else {
        echo json_encode(["success" => false, "message" => "❌ Error al guardar: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}
?>
