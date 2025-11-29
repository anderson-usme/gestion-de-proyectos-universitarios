<?php
require_once 'ControladorBase.php';
require_once '../modelo/ProductoEntregableModel.php';

class ProductoEntregableController extends ControladorBase {
    public function __construct() {
        parent::__construct(new ProductoEntregableModel());
    }

    public function listarPorProducto($id_producto) {
        return $this->modelo->getEntregablesPorProducto($id_producto);
    }
}
?>