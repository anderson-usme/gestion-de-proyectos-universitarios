<?php
require_once 'ControladorBase.php';
require_once '../modelo/EjecucionPresupuestoModel.php';

class EjecucionPresupuestoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new EjecucionPresupuestoModel());
    }

    public function listarPorPresupuesto($presupuesto_id) {
        return $this->modelo->getEjecucionPorPresupuesto($presupuesto_id);
    }
}
?>