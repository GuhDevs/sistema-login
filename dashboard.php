<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h1>Bem-vindo</h1>

    <p style="color:white; text-align:center;">
        <?php echo $_SESSION['nome']; ?>
    </p>

    <a href="logout.php">Sair</a>
</div>

</body>
</html>