<?php
header("Content-Type: application/json; charset=utf-8");
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["ok" => false, "mensaje" => "Metodo no permitido"]);
    exit;
}

$nombres = isset($_POST["nombres"]) ? trim($_POST["nombres"]) : "";
$direction = isset($_POST["direction"]) ? trim($_POST["direction"]) : "";
$correo = isset($_POST["correo"]) ? trim($_POST["correo"]) : "";
$comentarios = isset($_POST["comentarios"]) ? trim($_POST["comentarios"]) : "";

if ($nombres === "" || $direction === "" || $correo === "" || $comentarios === "") {
    echo json_encode(["ok" => false, "mensaje" => "Completa todos los campos"]);
    exit;
}

$stmt = mysqli_prepare($con, "INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nombres, $direction, $correo, $comentarios);
$ejecutar = mysqli_stmt_execute($stmt);

if (!$ejecutar) {
    echo json_encode(["ok" => false, "mensaje" => "Problemas al Enviar"]);
} else {
    echo json_encode(["ok" => true, "mensaje" => "Datos enviados correctamente"]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);