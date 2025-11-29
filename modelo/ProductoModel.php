<?php
require_once 'ModeloBase.php';

class ProductoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('producto');
    }

    public function getProductosConDetalles() {
        $query = "SELECT p.*, tp.nombre as tipo_producto 
                 FROM producto p
                 LEFT JOIN tipo_producto tp ON p.id_tipo_producto = tp.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>