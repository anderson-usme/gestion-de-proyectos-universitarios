<?php
require_once 'ControladorBase.php';
require_once '../modelo/ProyectoModel.php';

class ProyectoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ProyectoModel());
    }

    // Método para manejar acciones desde vistas
    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearProyecto();
            case 'actualizar':
                return $this->actualizarProyecto();
            case 'eliminar':
                return $this->eliminarProyecto();
            default:
                return null;
        }
    }

    private function crearProyecto() {
        if ($_POST) {
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'id_tipo_proyecto' => $_POST['id_tipo_proyecto'] ?? 1,
                'id_responsable' => $_POST['id_responsable'] ?? 1,
                'id_proyecto_padre' => $_POST['id_proyecto_padre'] ?? null
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Proyecto creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear proyecto'];
            }
        }
        return null;
    }

    private function actualizarProyecto() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin_prevista' => $_POST['fecha_fin_prevista'],
                'id_tipo_proyecto' => $_POST['id_tipo_proyecto'],
                'id_responsable' => $_POST['id_responsable']
            ];
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Proyecto actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar proyecto'];
            }
        }
        return null;
    }

    private function eliminarProyecto() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Proyecto eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar proyecto'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarConDetalles() {
        return $this->modelo->getProyectosConDetalles();
    }

    public function listarMicroproyectos($id_proyecto_padre) {
        return $this->modelo->getMicroproyectos($id_proyecto_padre);
    }
}
?>