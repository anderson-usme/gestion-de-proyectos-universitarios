<?php
require_once 'ControladorBase.php';
require_once '../modelo/UsuarioModel.php';

class UsuarioController extends ControladorBase {
    public function __construct() {
        parent::__construct(new UsuarioModel());
    }

    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearUsuario();
            case 'actualizar':
                return $this->actualizarUsuario();
            case 'eliminar':
                return $this->eliminarUsuario();
            default:
                return null;
        }
    }

    private function crearUsuario() {
        if ($_POST) {
            $datos = [
                'email' => $_POST['email'],
                'contrasena' => $_POST['contrasena'],
                'ruta_avatar' => $_POST['ruta_avatar'] ?? null,
                'activo' => $_POST['activo'] ?? 1
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear usuario'];
            }
        }
        return null;
    }

    private function actualizarUsuario() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'email' => $_POST['email'],
                'ruta_avatar' => $_POST['ruta_avatar'] ?? null,
                'activo' => $_POST['activo']
            ];
            
            if (!empty($_POST['contrasena'])) {
                $datos['contrasena'] = $_POST['contrasena'];
            }
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar usuario'];
            }
        }
        return null;
    }

    private function eliminarUsuario() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Usuario eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar usuario'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarActivos() {
        return $this->modelo->getUsuariosActivos();
    }
}
?>