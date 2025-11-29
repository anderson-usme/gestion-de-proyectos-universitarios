<?php
require_once 'ModeloBase.php';

class ResponsableModel extends ModeloBase {
    public function __construct() {
        parent::__construct('responsable');
    }

    public function getResponsablesConDetalles() {
        $query = "SELECT r.*, tr.titulo as tipo_responsable, u.email 
                 FROM responsable r
                 LEFT JOIN tipo_responsable tr ON r.id_tipo_responsable = tr.id
                 LEFT JOIN usuario u ON r.id_usuario = u.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>