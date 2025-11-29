<?php
require_once 'ControladorBase.php';
require_once '../modelo/PresupuestoModel.php';

class PresupuestoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new PresupuestoModel());
    }

    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearPresupuesto();
            case 'actualizar':
                return $this->actualizarPresupuesto();
            case 'eliminar':
                return $this->eliminarPresupuesto();
            default:
                return null;
        }
    }

    private function crearPresupuesto() {
        if ($_POST) {
            $datos = [
                'id_proyecto' => $_POST['id_proyecto'],
                'monto_solicitado' => $_POST['monto_solicitado'],
                'estado' => $_POST['estado'] ?? 'Pendiente',
                'periodo_anio' => $_POST['periodo_anio'],
                'observaciones' => $_POST['observaciones'] ?? null
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Presupuesto creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear presupuesto'];
            }
        }
        return null;
    }

    private function actualizarPresupuesto() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'monto_solicitado' => $_POST['monto_solicitado'],
                'estado' => $_POST['estado'],
                'monto_aprobado' => $_POST['monto_aprobado'] ?? null,
                'periodo_anio' => $_POST['periodo_anio'],
                'observaciones' => $_POST['observaciones'] ?? null
            ];
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Presupuesto actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar presupuesto'];
            }
        }
        return null;
    }

    private function eliminarPresupuesto() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Presupuesto eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar presupuesto'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarConDetalles() {
        return $this->modelo->getPresupuestosConDetalles();
    }

    public function obtenerPorProyecto($id_proyecto) {
        return $this->modelo->getPresupuestoPorProyecto($id_proyecto);
    }
}
?>