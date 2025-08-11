<?php
class Connection{
    private $host = "localhost";
    private $dbName = "escola";
    private $user = "root";
    private $password = "1234";
    protected ?PDO $conn = null;

    public function connect(): ?PDO {
        try {
            $this->conn = new PDO(
                "mysql:host=$this->host;dbname=$this->dbName",
                $this->user,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "Conectado";
            return $this->conn;
            
            
        } 
        catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
}

?>