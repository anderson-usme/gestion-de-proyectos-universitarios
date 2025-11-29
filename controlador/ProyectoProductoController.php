<?php
require_once 'ControladorBase.php';
require_once '../modelo/ProyectoProductoModel.php';

class ProyectoProductoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ProyectoProductoModel());
    }

    public function listarPorProyecto($id_proyecto) {
        return $this->modelo->getProductosPorProyecto($id_proyecto);
    }
}
?>