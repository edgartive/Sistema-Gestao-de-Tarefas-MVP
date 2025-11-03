<?php
session_start();
if(isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema Gestor de Tarefas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container-auth">
        <div class="auth-box">
            <h2>Cadastrar</h2>
            
            <?php if(isset($_SESSION['erro'])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo $_SESSION['erro']; 
                    unset($_SESSION['erro']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="../controllers/AuthController.php?action=cadastrar" method="POST">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha (mínimo 6 caracteres)</label>
                    <input type="password" id="senha" name="senha" required minlength="6">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
            </form>

            <p class="text-center">
                Já tem conta? <a href="login.php">Faça login</a>
            </p>
        </div>
    </div>
</body>
</html>