<?php
// controllers/TaskController.php

session_start();

// Verificar se usuário está logado
if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../views/login.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/Task.php';

$database = new Database();
$db = $database->getConnection();
$task = new Task($db);

$action = $_GET['action'] ?? '';
$task->usuario_id = $_SESSION['usuario_id'];

// CRIAR TAREFA
if($action == 'criar' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $task->titulo = $_POST['titulo'];
    $task->descricao = $_POST['descricao'];

    if(empty($task->titulo)) {
        $_SESSION['erro'] = "O título é obrigatório!";
        header("Location: ../views/dashboard.php");
        exit();
    }

    if($task->criar()) {
        $_SESSION['sucesso'] = "Tarefa criada com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao criar tarefa.";
    }
    header("Location: ../views/dashboard.php");
    exit();
}

// EDITAR TAREFA
if($action == 'editar' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $task->id = $_POST['id'];
    $task->titulo = $_POST['titulo'];
    $task->descricao = $_POST['descricao'];

    if(empty($task->titulo)) {
        $_SESSION['erro'] = "O título é obrigatório!";
        header("Location: ../views/dashboard.php");
        exit();
    }

    if($task->editar()) {
        $_SESSION['sucesso'] = "Tarefa atualizada com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao atualizar tarefa.";
    }
    header("Location: ../views/dashboard.php");
    exit();
}

// EXCLUIR TAREFA
if($action == 'excluir') {
    $task->id = $_GET['id'];

    if($task->excluir()) {
        $_SESSION['sucesso'] = "Tarefa excluída com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao excluir tarefa.";
    }
    header("Location: ../views/dashboard.php");
    exit();
}

// TOGGLE CONCLUÍDA
if($action == 'toggle') {
    $task->id = $_POST['id'];
    $task->concluida = $_POST['concluida'];

    if($task->toggleConcluida()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

// BUSCAR TAREFA (para edição)
if($action == 'buscar') {
    $task->id = $_GET['id'];
    
    if($task->buscarPorId()) {
        echo json_encode([
            'id' => $task->id,
            'titulo' => $task->titulo,
            'descricao' => $task->descricao
        ]);
    } else {
        echo json_encode(['error' => 'Tarefa não encontrada']);
    }
    exit();
}
?>