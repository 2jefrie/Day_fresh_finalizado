<?php
$conn = new mysqli("localhost", "root", "", "day_fresh");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
