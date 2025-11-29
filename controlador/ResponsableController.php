<?php
require_once 'ControladorBase.php';
require_once '../modelo/ResponsableModel.php';

class ResponsableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ResponsableModel());
    }

    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearResponsable();
            case 'actualizar':
                return $this->actualizarResponsable();
            case 'eliminar':
                return $this->eliminarResponsable();
            default:
                return null;
        }
    }

    private function crearResponsable() {
        if ($_POST) {
            $datos = [
                'nombre' => $_POST['nombre'],
                'id_tipo_responsable' => $_POST['id_tipo_responsable'],
                'id_usuario' => $_POST['id_usuario']
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Responsable creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear responsable'];
            }
        }
        return null;
    }

    private function actualizarResponsable() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'nombre' => $_POST['nombre'],
                'id_tipo_responsable' => $_POST['id_tipo_responsable'],
                'id_usuario' => $_POST['id_usuario']
            ];
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Responsable actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar responsable'];
            }
        }
        return null;
    }

    private function eliminarResponsable() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Responsable eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar responsable'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarConDetalles() {
        return $this->modelo->getResponsablesConDetalles();
    }
}
?>