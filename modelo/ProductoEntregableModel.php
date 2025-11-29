<?php
require_once 'ModeloBaseNM.php';

class ProductoEntregableModel extends ModeloBaseNM {
    public function __construct() {
        parent::__construct('producto_entregable', 'id_producto', 'id_entregable');
    }

    public function getEntregablesPorProducto($id_producto) {
        try {
            $query = "SELECT pe.*, e.titulo as entregable, e.fecha_fin_prevista
                     FROM producto_entregable pe
                     LEFT JOIN entregable e ON pe.id_entregable = e.id
                     WHERE pe.id_producto = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_producto]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getEntregablesPorProducto: " . $e->getMessage());
            return [];
        }
    }
}
?>