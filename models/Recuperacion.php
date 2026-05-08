<?php
class Recuperacion {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Buscar usuario por correo y rol
    public function buscarPorCorreoYRol($correo, $rol) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuarios WHERE correo = ? AND rol = ?"
        );
        $stmt->execute([$correo, $rol]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Guardar token único con expiración de 30 minutos
    public function guardarToken($id, $token) {
        $expiracion = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios 
             SET token_recuperacion = ?, token_expiracion = ? 
             WHERE id = ?"
        );
        return $stmt->execute([$token, $expiracion, $id]);
    }

    // Validar que el token exista y no haya expirado
    public function validarToken($token) {
        $ahora = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuarios 
             WHERE token_recuperacion = ? AND token_expiracion > ?"
        );
        $stmt->execute([$token, $ahora]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar contraseña y limpiar el token usado
    public function actualizarClave($id, $nuevaClave) {
        $hash = password_hash($nuevaClave, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios 
             SET clave = ?, token_recuperacion = NULL, token_expiracion = NULL 
             WHERE id = ?"
        );
        return $stmt->execute([$hash, $id]);
    }
}
?>