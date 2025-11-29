<?php
class ControladorBaseNM {
    protected $modelo;

    public function __construct($modelo) {
        $this->modelo = $modelo;
    }

    public function listar() {
        return $this->modelo->getAll();
    }

    public function ver($id1, $id2) {
        return $this->modelo->getById($id1, $id2);
    }

    public function crear($datos) {
        return $this->modelo->insert($datos);
    }

    public function eliminar($id1, $id2) {
        return $this->modelo->delete($id1, $id2);
    }

    public function existe($id1, $id2) {
        return $this->modelo->exists($id1, $id2);
    }
}
?>