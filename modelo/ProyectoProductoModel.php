<?php
require_once 'ModeloBaseNM.php';

class ProyectoProductoModel extends ModeloBaseNM {
    public function __construct() {
        parent::__construct('proyecto_producto', 'id_proyecto', 'id_producto');
    }

    public function getProductosPorProyecto($id_proyecto) {
        try {
            $query = "SELECT pp.*, p.titulo as producto, tp.nombre as tipo_producto
                     FROM proyecto_producto pp
                     LEFT JOIN producto p ON pp.id_producto = p.id
                     LEFT JOIN tipo_producto tp ON p.id_tipo_producto = tp.id
                     WHERE pp.id_proyecto = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_proyecto]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getProductosPorProyecto: " . $e->getMessage());
            return [];
        }
    }
}
?>