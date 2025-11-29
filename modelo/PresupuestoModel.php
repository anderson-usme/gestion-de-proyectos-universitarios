<?php
require_once 'ModeloBase.php';

class PresupuestoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('presupuesto');
    }

    public function getPresupuestoPorProyecto($id_proyecto) {
        $query = "SELECT * FROM presupuesto WHERE id_proyecto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_proyecto]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPresupuestosConDetalles() {
        $query = "SELECT p.*, pro.titulo as proyecto, pro.codigo as codigo_proyecto
                 FROM presupuesto p
                 LEFT JOIN proyecto pro ON p.id_proyecto = pro.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>