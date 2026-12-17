<?php
session_start();
include 'conexion.php';

if (isset($_POST["registrar"])) {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmar_password = $_POST["confirmar_password"] ?? "";

    if ($password !== $confirmar_password) {
        die("Las contraseñas no coinciden.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("El correo electrónico no es válido.");
    }

    // Encriptar contraseña de forma segura
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, apellidos, email, password) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $nombre, $apellidos, $email, $passwordHash);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../Login.php?registro=success");
            exit();
        } else {
            echo "Error al registrar el usuario.";
        }
    }
    mysqli_close($conexion);
}
?>
