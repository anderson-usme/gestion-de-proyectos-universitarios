<?php
require_once 'ModeloBase.php';

class EstadoProyectoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('estado_proyecto', 'id_proyecto');
    }

    public function getEstadoPorProyecto($id_proyecto) {
        try {
            $query = "SELECT ep.*, e.nombre as estado 
                     FROM estado_proyecto ep
                     LEFT JOIN estado e ON ep.id_estado = e.id
                     WHERE ep.id_proyecto = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_proyecto]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error en getEstadoPorProyecto: " . $e->getMessage());
            return false;
        }
    }
}
?>