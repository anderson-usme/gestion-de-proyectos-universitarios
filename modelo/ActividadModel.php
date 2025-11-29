<?php
require_once 'ModeloBase.php';

class ActividadModel extends ModeloBase {
    public function __construct() {
        parent::__construct('actividad');
    }

    public function getActividadesPorEntregable($id_entregable) {
        $query = "SELECT * FROM actividad WHERE id_entregable = ? ORDER BY fecha_inicio";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_entregable]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarAvance($id, $porcentaje_avance) {
        $query = "UPDATE actividad SET porcentaje_avance = ?, fecha_modificacion = CURDATE() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$porcentaje_avance, $id]);
    }
}
?>