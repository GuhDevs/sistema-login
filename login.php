<?php
session_start();
include("bd.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuario WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.html?error=1");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($senha, $user['senha_hash'])) {
    header("Location: index.html?error=2");
    exit;
}

$_SESSION['id'] = $user['id'];
$_SESSION['nome'] = $user['nome'];

header("Location: dashboard.php");
exit;
?>