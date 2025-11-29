<?php
require_once 'ModeloBase.php';

class ArchivoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('archivo');
    }

    public function getArchivosPorEntregable($id_entregable) {
        $query = "SELECT a.*, u.email as usuario_subio
                 FROM archivo a
                 LEFT JOIN archivo_entregable ae ON a.id = ae.id_archivo
                 LEFT JOIN usuario u ON a.id_usuario = u.id
                 WHERE ae.id_entregable = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_entregable]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>