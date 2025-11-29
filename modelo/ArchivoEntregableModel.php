<?php
require_once 'ModeloBaseNM.php';

class ArchivoEntregableModel extends ModeloBaseNM {
    public function __construct() {
        parent::__construct('archivo_entregable', 'id_archivo', 'id_entregable');
    }

    public function getArchivosPorEntregable($id_entregable) {
        try {
            $query = "SELECT ae.*, a.nombre as archivo_nombre, a.ruta, a.tipo
                     FROM archivo_entregable ae
                     LEFT JOIN archivo a ON ae.id_archivo = a.id
                     WHERE ae.id_entregable = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id_entregable]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getArchivosPorEntregable: " . $e->getMessage());
            return [];
        }
    }
}
?>