<?php
require_once 'ControladorBase.php';
require_once '../modelo/ActividadModel.php';

class ActividadController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ActividadModel());
    }

    public function listarPorEntregable($id_entregable) {
        return $this->modelo->getActividadesPorEntregable($id_entregable);
    }

    public function actualizarAvance($id, $porcentaje_avance) {
        return $this->modelo->actualizarAvance($id, $porcentaje_avance);
    }
}
?>