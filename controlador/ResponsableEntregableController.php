<?php
require_once 'ControladorBase.php';
require_once '../modelo/ResponsableEntregableModel.php';

class ResponsableEntregableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ResponsableEntregableModel());
    }

    public function listarPorResponsable($id_responsable) {
        return $this->modelo->getEntregablesPorResponsable($id_responsable);
    }
}
?>