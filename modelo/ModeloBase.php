<?php
require_once '../config.php';

class ModeloBase {
    protected $db;
    protected $tabla;
    protected $pk = 'id';

    public function __construct($tabla, $pk = 'id') {
        $this->db = (new Database())->getConnection();
        $this->tabla = $tabla;
        $this->pk = $pk;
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

    public function getById($id) {
        try {
            $query = "SELECT * FROM " . $this->tabla . " WHERE " . $this->pk . " = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id]);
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

    public function update($id, $datos) {
        try {
            $set = "";
            foreach($datos as $key => $value) {
                $set .= "$key = :$key, ";
            }
            $set = rtrim($set, ", ");

            $query = "UPDATE " . $this->tabla . " SET $set WHERE " . $this->pk . " = :id";
            $datos['id'] = $id;
            $stmt = $this->db->prepare($query);
            return $stmt->execute($datos);
        } catch (PDOException $e) {
            error_log("Error en update: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->tabla . " WHERE " . $this->pk . " = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error en delete: " . $e->getMessage());
            return false;
        }
    }
}
?>