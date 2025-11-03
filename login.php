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
    <title>Login - Sistema Gestor de Tarefas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container-auth">
        <div class="auth-box">
            <h2>Login</h2>
            
            <?php if(isset($_SESSION['erro'])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo $_SESSION['erro']; 
                    unset($_SESSION['erro']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['sucesso'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['sucesso']; 
                    unset($_SESSION['sucesso']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="../controllers/AuthController.php?action=login" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>

            <p class="text-center">
                Não tem conta? <a href="cadastro.php">Cadastre-se</a>
            </p>
        </div>
    </div>
</body>
</html>