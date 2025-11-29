<?php
require_once 'ModeloBase.php';

class DistribucionPresupuestoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('distribucion_presupuesto');
    }

    public function getDistribucionPorPresupuesto($presupuesto_padre_id) {
        $query = "SELECT dp.*, p.titulo as proyecto_hijo, p.codigo as codigo_proyecto
                 FROM distribucion_presupuesto dp
                 LEFT JOIN proyecto p ON dp.proyecto_hijo_id = p.id
                 WHERE dp.presupuesto_padre_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$presupuesto_padre_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>