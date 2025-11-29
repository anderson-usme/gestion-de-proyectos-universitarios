<?php
class Database {
    // CREDENCIALES INFINITYFREE - COMPLETAS
    private $host = "sql304.infinityfree.com";
    private $db_name = "if0_40551038_universidad_gestion_proyectos";
    private $username = "if0_40551038";
    private $password = "patito70383996";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                $this->username, 
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            error_log("Error de conexión: " . $exception->getMessage());
            throw new Exception("Error en el sistema. Por favor, intente más tarde.");
        }
        return $this->conn;
    }
}

function sendJsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>