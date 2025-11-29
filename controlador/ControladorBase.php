<?php
class ControladorBase {
    protected $modelo;

    public function __construct($modelo) {
        $this->modelo = $modelo;
    }

    public function listar() {
        return $this->modelo->getAll();
    }

    public function ver($id) {
        return $this->modelo->getById($id);
    }

    public function crear($datos) {
        return $this->modelo->insert($datos);
    }

    public function actualizar($id, $datos) {
        return $this->modelo->update($id, $datos);
    }

    public function eliminar($id) {
        return $this->modelo->delete($id);
    }
}
?>