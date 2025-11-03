<?php
// models/Task.php

class Task {
    private $conn;
    private $table_name = "tarefas";

    public $id;
    public $titulo;
    public $descricao;
    public $concluida;
    public $usuario_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar nova tarefa
    public function criar() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (titulo, descricao, usuario_id) 
                  VALUES (:titulo, :descricao, :usuario_id)";

        $stmt = $this->conn->prepare($query);

        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":usuario_id", $this->usuario_id);

        return $stmt->execute();
    }

    // Listar tarefas do usuário
    public function listarPorUsuario($filtro = 'todas') {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE usuario_id = :usuario_id";

        if($filtro == 'pendentes') {
            $query .= " AND concluida = 0";
        } elseif($filtro == 'concluidas') {
            $query .= " AND concluida = 1";
        }

        $query .= " ORDER BY data_criacao DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":usuario_id", $this->usuario_id);
        $stmt->execute();

        return $stmt;
    }

    // Buscar tarefa por ID
    public function buscarPorId() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id = :id AND usuario_id = :usuario_id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":usuario_id", $this->usuario_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->titulo = $row['titulo'];
            $this->descricao = $row['descricao'];
            $this->concluida = $row['concluida'];
            return true;
        }
        return false;
    }

    // Editar tarefa
    public function editar() {
        $query = "UPDATE " . $this->table_name . " 
                  SET titulo = :titulo, descricao = :descricao 
                  WHERE id = :id AND usuario_id = :usuario_id";

        $stmt = $this->conn->prepare($query);

        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":usuario_id", $this->usuario_id);

        return $stmt->execute();
    }

    // Excluir tarefa
    public function excluir() {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE id = :id AND usuario_id = :usuario_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":usuario_id", $this->usuario_id);

        return $stmt->execute();
    }

    // Marcar como concluída/pendente
    public function toggleConcluida() {
        $query = "UPDATE " . $this->table_name . " 
                  SET concluida = :concluida 
                  WHERE id = :id AND usuario_id = :usuario_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":concluida", $this->concluida);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":usuario_id", $this->usuario_id);

        return $stmt->execute();
    }

    // Contar tarefas pendentes
    public function contarPendentes() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE usuario_id = :usuario_id AND concluida = 0";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":usuario_id", $this->usuario_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>