<?php
require_once 'ControladorBase.php';
require_once '../modelo/DistribucionPresupuestoModel.php';

class DistribucionPresupuestoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new DistribucionPresupuestoModel());
    }

    public function listarPorPresupuesto($presupuesto_padre_id) {
        return $this->modelo->getDistribucionPorPresupuesto($presupuesto_padre_id);
    }
}
?>