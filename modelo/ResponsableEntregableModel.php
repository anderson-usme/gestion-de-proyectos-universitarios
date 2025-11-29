<?php
require_once 'ModeloBaseNM.php';

class ResponsableEntregableModel extends ModeloBaseNM {
    public function __construct() {
        parent::__construct('responsable_entregable', 'id_responsable', 'id_entregable');
    }

    public function getEntregablesPorResponsable($id_responsable) {
        try {
            $query = "SELECT re.*, e.titulo as entregable, p.titulo as producto
                     FROM responsable_entregable re
                     LEFT JOIN entregable e ON re.id_entregable = e.id
                     LEFT JOIN producto_entregable pe ON e.id = pe.id_entregable
                     LEFT JOIN producto p ON pe.id_producto = p.id
                     WHERE re.id_responsable = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_responsable]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getEntregablesPorResponsable: " . $e->getMessage());
            return [];
        }
    }
}
?>