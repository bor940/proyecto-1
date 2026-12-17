<?php
session_start();
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        header("Location: ../login.php?error=1");
        exit();
    }

    $stmt = $conexion->prepare("SELECT nombre, email, password FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_object()) {
        if (password_verify($password, $usuario->password)) {
            $_SESSION["usuario"] = !empty($usuario->nombre) ? $usuario->nombre : $usuario->email;
            header("Location: ../Menu.php");
            exit();
        }
    }

    header("Location: ../login.php?error=1");
    exit();
}

header("Location: ../login.php");
exit();