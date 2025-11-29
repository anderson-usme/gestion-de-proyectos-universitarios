<?php
require_once 'ControladorBase.php';
require_once '../modelo/TipoProductoModel.php';

class TipoProductoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new TipoProductoModel());
    }
}
?>