<?php
include('conexion.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['email']);
    $contrasena = trim($_POST['password']);

    if (empty($correo) || empty($contrasena)) {
        echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
        exit;
    }

    // Buscar al usuario por correo
    $sql = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $sql->bind_param("s", $correo);
    $sql->execute();
    $resultado = $sql->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // ⚠️ Verificar si el usuario está habilitado
        if ($usuario['estado'] === 'inhabilitado') {
            echo "<script>
                alert('Tu cuenta está inhabilitada. Contacta al administrador para habilitarla.');
                window.history.back();
            </script>";
            exit;
        }

        // 💡 Si no estás usando contraseñas encriptadas (como dijiste antes)
        if ($contrasena === $usuario['contrasena']) {
            $_SESSION['usuario'] = $usuario['nombre'];
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['correo'] = $usuario['correo'];
            
            header("Location: nuevo.php");
            exit;
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('El correo no está registrado'); window.history.back();</script>";
    }

    $sql->close();
    $conn->close();
}
?>
