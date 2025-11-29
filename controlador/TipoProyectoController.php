<?php
require_once 'ControladorBase.php';
require_once '../modelo/TipoProyectoModel.php';

class TipoProyectoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new TipoProyectoModel());
    }
}
?>