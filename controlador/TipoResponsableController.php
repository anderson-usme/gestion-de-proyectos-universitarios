<?php
require_once 'ControladorBase.php';
require_once '../modelo/TipoResponsableModel.php';

class TipoResponsableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new TipoResponsableModel());
    }
}
?>