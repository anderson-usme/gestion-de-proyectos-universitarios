<?php
require_once 'ModeloBase.php';

class EntregableModel extends ModeloBase {
    public function __construct() {
        parent::__construct('entregable');
    }

    public function getEntregablesConDetalles() {
        $query = "SELECT e.*, p.titulo as producto, r.nombre as responsable
                 FROM entregable e
                 LEFT JOIN producto_entregable pe ON e.id = pe.id_entregable
                 LEFT JOIN producto p ON pe.id_producto = p.id
                 LEFT JOIN responsable_entregable re ON e.id = re.id_entregable
                 LEFT JOIN responsable r ON re.id_responsable = r.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>