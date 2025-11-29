<?php
require_once '../config.php';

class ModeloBaseNM {
    protected $db;
    protected $tabla;
    protected $pk1;
    protected $pk2;

    public function __construct($tabla, $pk1, $pk2) {
        $this->db = (new Database())->getConnection();
        $this->tabla = $tabla;
        $this->pk1 = $pk1;
        $this->pk2 = $pk2;
    }

    public function getAll() {
        try {
            $query = "SELECT * FROM " . $this->tabla;
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getAll: " . $e->getMessage());
            return [];
        }
    }

    public function getById($id1, $id2) {
        try {
            $query = "SELECT * FROM " . $this->tabla . " WHERE {$this->pk1} = ? AND {$this->pk2} = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id1, $id2]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error en getById: " . $e->getMessage());
            return false;
        }
    }

    public function insert($datos) {
        try {
            $campos = implode(", ", array_keys($datos));
            $placeholders = ":" . implode(", :", array_keys($datos));
            
            $query = "INSERT INTO " . $this->tabla . " ($campos) VALUES ($placeholders)";
            $stmt = $this->db->prepare($query);
            return $stmt->execute($datos);
        } catch (PDOException $e) {
            error_log("Error en insert: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id1, $id2) {
        try {
            $query = "DELETE FROM " . $this->tabla . " WHERE {$this->pk1} = ? AND {$this->pk2} = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([$id1, $id2]);
        } catch (PDOException $e) {
            error_log("Error en delete: " . $e->getMessage());
            return false;
        }
    }

    public function exists($id1, $id2) {
        try {
            $query = "SELECT 1 FROM " . $this->tabla . " WHERE {$this->pk1} = ? AND {$this->pk2} = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id1, $id2]);
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            error_log("Error en exists: " . $e->getMessage());
            return false;
        }
    }
}
?>