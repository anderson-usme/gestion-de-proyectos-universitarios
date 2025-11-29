<?php
require_once 'ControladorBase.php';
require_once '../modelo/ArchivoModel.php';

class ArchivoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ArchivoModel());
    }

    public function listarPorEntregable($id_entregable) {
        return $this->modelo->getArchivosPorEntregable($id_entregable);
    }
}
?>