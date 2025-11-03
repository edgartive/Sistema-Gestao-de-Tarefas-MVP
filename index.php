<?php
session_start();
if(isset($_SESSION['usuario_id'])) {
    header("Location: ../views/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Gestor de Tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-home">
        <div class="welcome-box">
            <h1>📋 Task Manager</h1>
            <p>Organize suas tarefas de forma simples e eficiente</p>
            <div class="btn-group">
                <a href="../views/login.php" class="btn btn-primary">Entrar</a>
                <a href="../views/cadastro.php" class="btn btn-secondary">Cadastrar</a>
            </div>
        </div>
    </div>
</body>
</html>