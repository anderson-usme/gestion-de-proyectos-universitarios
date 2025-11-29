<?php
require_once 'ModeloBase.php';

class EjecucionPresupuestoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('ejecucion_presupuesto');
    }

    public function getEjecucionPorPresupuesto($presupuesto_id) {
        $query = "SELECT * FROM ejecucion_presupuesto WHERE presupuesto_id = ? ORDER BY anio";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$presupuesto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>