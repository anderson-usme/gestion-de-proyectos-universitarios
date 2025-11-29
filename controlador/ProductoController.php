<?php
require_once 'ControladorBase.php';
require_once '../modelo/ProductoModel.php';

class ProductoController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ProductoModel());
    }

    public function manejarAccion() {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'crear':
                return $this->crearProducto();
            case 'actualizar':
                return $this->actualizarProducto();
            case 'eliminar':
                return $this->eliminarProducto();
            default:
                return null;
        }
    }

    private function crearProducto() {
        if ($_POST) {
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'id_tipo_producto' => $_POST['id_tipo_producto'] ?? 1
            ];
            
            $resultado = $this->crear($datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Producto creado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al crear producto'];
            }
        }
        return null;
    }

    private function actualizarProducto() {
        if ($_POST) {
            $id = $_POST['id'];
            $datos = [
                'codigo' => $_POST['codigo'],
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'id_tipo_producto' => $_POST['id_tipo_producto']
            ];
            
            $resultado = $this->actualizar($id, $datos);
            if ($resultado) {
                return ['success' => true, 'message' => 'Producto actualizado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al actualizar producto'];
            }
        }
        return null;
    }

    private function eliminarProducto() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $resultado = $this->eliminar($id);
            if ($resultado) {
                return ['success' => true, 'message' => 'Producto eliminado correctamente'];
            } else {
                return ['success' => false, 'error' => 'Error al eliminar producto'];
            }
        }
        return ['success' => false, 'error' => 'ID no válido'];
    }

    public function listarConDetalles() {
        return $this->modelo->getProductosConDetalles();
    }
}
?>