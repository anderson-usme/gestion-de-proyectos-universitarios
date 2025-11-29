<?php
require_once 'ControladorBase.php';
require_once '../modelo/ArchivoEntregableModel.php';

class ArchivoEntregableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ArchivoEntregableModel());
    }

    public function listarPorEntregable($id_entregable) {
        return $this->modelo->getArchivosPorEntregable($id_entregable);
    }
}
?>