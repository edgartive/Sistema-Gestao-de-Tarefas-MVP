<?php
// models/User.php

class User {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nome;
    public $email;
    public $senha;
    public $senha_hash;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Cadastrar novo usuário
    public function cadastrar() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, email, senha_hash) 
                  VALUES (:nome, :email, :senha_hash)";

        $stmt = $this->conn->prepare($query);

        // Sanitizar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->senha_hash = password_hash($this->senha, PASSWORD_BCRYPT);

        // Bind dos parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha_hash", $this->senha_hash);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Verificar se email já existe
    public function emailExiste() {
        $query = "SELECT id, nome, email, senha_hash 
                  FROM " . $this->table_name . " 
                  WHERE email = :email 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->nome = $row['nome'];
            $this->email = $row['email'];
            $this->senha_hash = $row['senha_hash'];
            return true;
        }
        return false;
    }

    // Autenticar usuário
    public function autenticar() {
        if($this->emailExiste()) {
            if(password_verify($this->senha, $this->senha_hash)) {
                return true;
            }
        }
        return false;
    }
}
?>