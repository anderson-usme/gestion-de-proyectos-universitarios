<?php
require_once 'ModeloBase.php';

class ObjetivoEstrategicoModel extends ModeloBase {
    public function __construct() {
        parent::__construct('objetivo_estrategico');
    }

    public function getObjetivosConDetalles() {
        $query = "SELECT oe.*, ve.titulo as variable_estrategica
                 FROM objetivo_estrategico oe
                 LEFT JOIN variable_estrategica ve ON oe.id_var = ve.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>