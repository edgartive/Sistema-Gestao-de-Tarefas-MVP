<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
require_once '../models/Task.php';

$database = new Database();
$db = $database->getConnection();
$task = new Task($db);
$task->usuario_id = $_SESSION['usuario_id'];

$filtro = $_GET['filtro'] ?? 'todas';
$stmt = $task->listarPorUsuario($filtro);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pendentes = $task->contarPendentes();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema Gestor de Tarefas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="dashboard">
        <header class="dashboard-header">
            <div class="header-content">
                <h1>📋 Minhas Tarefas</h1>
                <div class="user-info">
                    <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
                    <a href="../controllers/AuthController.php?action=logout" class="btn btn-secondary">Sair</a>
                </div>
            </div>
        </header>

        <div class="dashboard-content">
            <?php if(isset($_SESSION['sucesso'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['erro'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['erro']; unset($_SESSION['erro']); ?>
                </div>
            <?php endif; ?>

            <div class="task-controls">
                <button class="btn btn-primary" onclick="abrirModalNova()">+ Nova Tarefa</button>
                
                <div class="filter-group">
                    <span class="badge">📊 <?php echo $pendentes; ?> pendente(s)</span>
                    <select id="filtro" onchange="filtrarTarefas()">
                        <option value="todas" <?php echo $filtro == 'todas' ? 'selected' : ''; ?>>Todas</option>
                        <option value="pendentes" <?php echo $filtro == 'pendentes' ? 'selected' : ''; ?>>Pendentes</option>
                        <option value="concluidas" <?php echo $filtro == 'concluidas' ? 'selected' : ''; ?>>Concluídas</option>
                    </select>
                </div>
            </div>

            <div class="tasks-list">
                <?php if(empty($tarefas)): ?>
                    <div class="empty-state">
                        <p>Nenhuma tarefa encontrada</p>
                    </div>
                <?php else: ?>
                    <?php foreach($tarefas as $tarefa): ?>
                        <div class="task-item <?php echo $tarefa['concluida'] ? 'concluida' : ''; ?>">
                            <div class="task-check">
                                <input type="checkbox" 
                                       <?php echo $tarefa['concluida'] ? 'checked' : ''; ?>
                                       onchange="toggleTarefa(<?php echo $tarefa['id']; ?>, this.checked)">
                            </div>
                            <div class="task-content">
                                <h3><?php echo htmlspecialchars($tarefa['titulo']); ?></h3>
                                <p><?php echo htmlspecialchars($tarefa['descricao']); ?></p>
                                <small>Criada em: <?php echo date('d/m/Y H:i', strtotime($tarefa['data_criacao'])); ?></small>
                            </div>
                            <div class="task-actions">
                                <button class="btn-icon" onclick="editarTarefa(<?php echo $tarefa['id']; ?>)" title="Editar">✏️</button>
                                <button class="btn-icon" onclick="excluirTarefa(<?php echo $tarefa['id']; ?>)" title="Excluir">🗑️</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Nova Tarefa -->
    <div id="modalNova" class="modal">
        <div class="modal-content">
            <span class="close" onclick="fecharModal('modalNova')">&times;</span>
            <h2>Nova Tarefa</h2>
            <form action="../controllers/TaskController.php?action=criar" method="POST">
                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>
                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Criar Tarefa</button>
            </form>
        </div>
    </div>

    <!-- Modal Editar Tarefa -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <span class="close" onclick="fecharModal('modalEditar')">&times;</span>
            <h2>Editar Tarefa</h2>
            <form action="../controllers/TaskController.php?action=editar" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="form-group">
                    <label for="edit_titulo">Título</label>
                    <input type="text" id="edit_titulo" name="titulo" required>
                </div>
                <div class="form-group">
                    <label for="edit_descricao">Descrição</label>
                    <textarea id="edit_descricao" name="descricao" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </form>
        </div>
    </div>

    <script src="../public/js/app.js"></script>
</body>
</html>