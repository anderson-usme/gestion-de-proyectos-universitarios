<?php
require_once 'ControladorBase.php';
require_once '../modelo/MetaProyectoModel.php';

class MetaProyectoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new MetaProyectoModel());
    }

    public function listarPorProyecto($id_proyecto) {
        return $this->modelo->getMetasPorProyecto($id_proyecto);
    }
}
?>