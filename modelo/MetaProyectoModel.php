<?php
require_once 'ModeloBaseNM.php';

class MetaProyectoModel extends ModeloBaseNM {
    public function __construct() {
        parent::__construct('meta_proyecto', 'id_meta', 'id_proyecto');
    }

    public function getMetasPorProyecto($id_proyecto) {
        try {
            $query = "SELECT mp.*, me.titulo as meta_estrategica, oe.titulo as objetivo, ve.titulo as variable
                     FROM meta_proyecto mp
                     LEFT JOIN meta_estrategica me ON mp.id_meta = me.id
                     LEFT JOIN objetivo_estrategico oe ON me.id_obj = oe.id
                     LEFT JOIN variable_estrategica ve ON oe.id_var = ve.id
                     WHERE mp.id_proyecto = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_proyecto]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getMetasPorProyecto: " . $e->getMessage());
            return [];
        }
    }
}
?>