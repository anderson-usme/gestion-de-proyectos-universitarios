<?php
require_once 'ControladorBase.php';
require_once '../modelo/EntregableModel.php';

class EntregableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new EntregableModel());
    }

    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearEntregable();
            case 'actualizar':
                return $this->actualizarEntregable();
            case 'eliminar':
                return $this->eliminarEntregable();
            default:
                return null;
        }
    }

    private function crearEntregable() {
        if ($_POST) {
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista']
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Entregable creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear entregable'];
            }
        }
        return null;
    }

    private function actualizarEntregable() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista']
            ];
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Entregable actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar entregable'];
            }
        }
        return null;
    }

    private function eliminarEntregable() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Entregable eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar entregable'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarConDetalles() {
        return $this->modelo->getEntregablesConDetalles();
    }
}
?>