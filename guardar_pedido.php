<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$user = "root";
$pass = "";
$db = "day_fresh";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "❌ Error de conexión: " . $conn->connect_error]);
    exit;
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "message" => "Error al procesar datos JSON."]);
    exit;
}

$productos = $data["productos"] ?? null;
$total = $data["total"] ?? null;
$direccion = trim($data["direccion"] ?? '');
$nombre = trim($data["nombre"] ?? '');
$telefono = trim($data["telefono"] ?? '');
$municipio = trim($data["municipio"] ?? '');
$tipo_cliente = trim($data["tipo_cliente"] ?? '');

if (
    empty($productos) || !is_array($productos) ||
    $total === null || $direccion === "" ||
    $nombre === "" || $telefono === "" || $municipio === "" || $tipo_cliente === ""
) {
    echo json_encode(["success" => false, "message" => "⚠️ Campos incompletos."]);
    exit;
}

$productos_json = json_encode($productos, JSON_UNESCAPED_UNICODE);
$total = floatval($total);

$stmt = $conn->prepare("
    INSERT INTO pedidos (productos, total, direccion, nombre, telefono, municipio, tipo_cliente)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sdsssss", $productos_json, $total, $direccion, $nombre, $telefono, $municipio, $tipo_cliente);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "✅ Pedido guardado correctamente."]);
} else {
    echo json_encode(["success" => false, "message" => "❌ Error al guardar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
