// app.js - JavaScript do Sistema Gestor de Tarefas

// Abrir modal de nova tarefa
function abrirModalNova() {
    document.getElementById('modalNova').classList.add('show');
}

// Fechar modal
function fecharModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
}

// Toggle tarefa concluída
function toggleTarefa(id, concluida) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('concluida', concluida ? 1 : 0);

    fetch('../controllers/TaskController.php?action=toggle', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            alert('Erro ao atualizar tarefa');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao atualizar tarefa');
    });
}

// Editar tarefa
function editarTarefa(id) {
    fetch('../controllers/TaskController.php?action=buscar&id=' + id)
    .then(response => response.json())
    .then(data => {
        if(data.error) {
            alert(data.error);
            return;
        }

        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_titulo').value = data.titulo;
        document.getElementById('edit_descricao').value = data.descricao;
        
        document.getElementById('modalEditar').classList.add('show');
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao carregar tarefa');
    });
}

// Excluir tarefa
function excluirTarefa(id) {
    if(confirm('Tem certeza que deseja excluir esta tarefa?')) {
        window.location.href = '../controllers/TaskController.php?action=excluir&id=' + id;
    }
}

// Filtrar tarefas
function filtrarTarefas() {
    const filtro = document.getElementById('filtro').value;
    window.location.href = 'dashboard.php?filtro=' + filtro;
}

// Fechar alertas automaticamente após 5 segundos
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});