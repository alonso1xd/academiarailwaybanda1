<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";
$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

$stmt = mysqli_prepare($con, "SELECT usuario, password FROM academia WHERE usuario = ? AND password = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "ss", $usuario, $password);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) === 1) {
    $_SESSION["usuario"] = $usuario;
    header("Location: pagina.html");
    exit;
} else {
    echo "<script>alert('Usuario Incorrecto');</script>";
    echo "<script>window.location.href='login.html';</script>";
    exit;
}