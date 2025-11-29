<?php
require_once 'ModeloBase.php';

class MetaEstrategicaModel extends ModeloBase {
    public function __construct() {
        parent::__construct('meta_estrategica');
    }

    public function getMetasConDetalles() {
        $query = "SELECT me.*, oe.titulo as objetivo_estrategico, ve.titulo as variable_estrategica
                 FROM meta_estrategica me
                 LEFT JOIN objetivo_estrategico oe ON me.id_obj = oe.id
                 LEFT JOIN variable_estrategica ve ON oe.id_var = ve.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>