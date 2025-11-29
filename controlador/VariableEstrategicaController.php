<?php
require_once 'ControladorBase.php';
require_once '../modelo/VariableEstrategicaModel.php';

class VariableEstrategicaController extends ControladorBase {
    public function __construct() {
        parent::__construct(new VariableEstrategicaModel());
    }
}
?>