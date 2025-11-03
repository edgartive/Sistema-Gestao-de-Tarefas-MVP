<?php
// controllers/AuthController.php

session_start();

require_once '../config/database.php';
require_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$action = $_GET['action'] ?? '';

// CADASTRO
if($action == 'cadastrar' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user->nome = $_POST['nome'];
    $user->email = $_POST['email'];
    $user->senha = $_POST['senha'];

    // Validações
    if(empty($user->nome) || empty($user->email) || empty($user->senha)) {
        $_SESSION['erro'] = "Todos os campos são obrigatórios!";
        header("Location: ../views/cadastro.php");
        exit();
    }

    if(!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['erro'] = "Email inválido!";
        header("Location: ../views/cadastro.php");
        exit();
    }

    if(strlen($user->senha) < 6) {
        $_SESSION['erro'] = "A senha deve ter no mínimo 6 caracteres!";
        header("Location: ../views/cadastro.php");
        exit();
    }

    // Verificar se email já existe
    $user_check = new User($db);
    $user_check->email = $user->email;
    if($user_check->emailExiste()) {
        $_SESSION['erro'] = "Este email já está cadastrado!";
        header("Location: ../views/cadastro.php");
        exit();
    }

    // Cadastrar
    if($user->cadastrar()) {
        $_SESSION['sucesso'] = "Cadastro realizado com sucesso! Faça login.";
        header("Location: ../views/login.php");
    } else {
        $_SESSION['erro'] = "Erro ao cadastrar. Tente novamente.";
        header("Location: ../views/cadastro.php");
    }
    exit();
}

// LOGIN
if($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user->email = $_POST['email'];
    $user->senha = $_POST['senha'];

    if(empty($user->email) || empty($user->senha)) {
        $_SESSION['erro'] = "Email e senha são obrigatórios!";
        header("Location: ../views/login.php");
        exit();
    }

    if($user->autenticar()) {
        $_SESSION['usuario_id'] = $user->id;
        $_SESSION['usuario_nome'] = $user->nome;
        $_SESSION['usuario_email'] = $user->email;
        header("Location: ../views/dashboard.php");
    } else {
        $_SESSION['erro'] = "Email ou senha incorretos!";
        header("Location: ../views/login.php");
    }
    exit();
}

// LOGOUT
if($action == 'logout') {
    session_destroy();
    header("Location: ../public/index.php");
    exit();
}
?>