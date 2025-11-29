<?php
require_once 'ModeloBase.php';

class ProyectoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('proyecto');
    }

    public function getProyectosConDetalles() {
        $query = "SELECT p.*, tp.nombre as tipo_proyecto, r.nombre as responsable, e.nombre as estado
                 FROM proyecto p
                 LEFT JOIN tipo_proyecto tp ON p.id_tipo_proyecto = tp.id
                 LEFT JOIN responsable r ON p.id_responsable = r.id
                 LEFT JOIN estado_proyecto ep ON p.id = ep.id_proyecto
                 LEFT JOIN estado e ON ep.id_estado = e.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMicroproyectos($id_proyecto_padre) {
        $query = "SELECT p.*, tp.nombre as tipo_proyecto, r.nombre as responsable, e.nombre as estado
                 FROM proyecto p
                 LEFT JOIN tipo_proyecto tp ON p.id_tipo_proyecto = tp.id
                 LEFT JOIN responsable r ON p.id_responsable = r.id
                 LEFT JOIN estado_proyecto ep ON p.id = ep.id_proyecto
                 LEFT JOIN estado e ON ep.id_estado = e.id
                 WHERE p.id_proyecto_padre = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_proyecto_padre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>