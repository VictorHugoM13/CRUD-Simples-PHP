<?php
require_once "Connection.php";

class Aluno {
    private ?PDO $conn;

    public function __construct() {
        $db = new Connection();
        $this->conn = $db->connect();
    }

    // CREATE
    public function create(string $nome, string $email): bool {
        $sql = "INSERT INTO alunos (nome, email) VALUES (:nome, :email)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":email", $email);
        return $stmt->execute();
    }



    // READ
    public function read(): array {
        $sql = "SELECT * FROM alunos";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update(int $id, string $nome, string $email): bool {
        $sql = "UPDATE alunos SET nome = :nome, email = :email WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":email", $email);
        return $stmt->execute();
    }

    // DELETE
    public function delete(int $id): bool {
        $sql = "DELETE FROM alunos WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
$aluno = new Aluno();

// Criar
$aluno->create("Maria Souza", "maria@email.com");

// Listar
print_r($aluno->read());

// Atualizar
$aluno->update(1, "Maria Silva", "mariasilva@email.com");

// Deletar
$aluno->delete(1);

?>
