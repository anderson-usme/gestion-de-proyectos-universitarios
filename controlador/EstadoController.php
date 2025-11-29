<?php
require_once 'ControladorBase.php';
require_once '../modelo/EstadoModel.php';

class EstadoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new EstadoModel());
    }
}
?>