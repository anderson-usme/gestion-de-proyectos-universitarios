<?php
require_once 'ControladorBase.php';
require_once '../modelo/EstadoProyectoModel.php';

class EstadoProyectoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new EstadoProyectoModel());
    }

    public function obtenerPorProyecto($id_proyecto) {
        return $this->modelo->getEstadoPorProyecto($id_proyecto);
    }
}
?>