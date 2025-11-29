<?php
require_once 'ControladorBase.php';
require_once '../modelo/MetaEstrategicaModel.php';

class MetaEstrategicaController extends ControladorBase {
    public function __construct() {
        parent::__construct(new MetaEstrategicaModel());
    }

    public function listarConDetalles() {
        return $this->modelo->getMetasConDetalles();
    }
}
?>