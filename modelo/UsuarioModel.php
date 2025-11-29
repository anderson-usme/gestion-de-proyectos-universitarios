<?php
require_once 'ModeloBase.php';

class UsuarioModel extends ModeloBase {
    public function __construct() {
        parent::__construct('usuario');
    }

    public function autenticar($email, $contrasena) {
        try {
            $query = "SELECT * FROM usuario WHERE email = ? AND activo = 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            // Como las contraseñas están en texto plano en la BD de ejemplo
            if ($usuario && $contrasena === $usuario['contrasena']) {
                return $usuario;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error en autenticar: " . $e->getMessage());
            return false;
        }
    }

    public function getUsuariosActivos() {
        try {
            $query = "SELECT * FROM usuario WHERE activo = 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en getUsuariosActivos: " . $e->getMessage());
            return [];
        }
    }
}
?>