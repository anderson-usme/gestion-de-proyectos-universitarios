<?php
require_once 'ControladorBase.php';
require_once '../modelo/ObjetivoEstrategicoModel.php';

class ObjetivoEstrategicoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ObjetivoEstrategicoModel());
    }

    public function listarConDetalles() {
        return $this->modelo->getObjetivosConDetalles();
    }
}
?>