<?php
class Empresa {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtener empresas filtradas por estado
    public function getEmpresas($estado = null) {
        if ($estado) {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM usuarios WHERE rol = 'empresa' AND estado = ? ORDER BY created_at DESC"
            );
            $stmt->execute([$estado]);
        } else {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM usuarios WHERE rol = 'empresa' ORDER BY created_at DESC"
            );
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Aprobar empresa y asignar porcentaje de comisión
    public function aprobar($id, $comision) {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios 
             SET estado = 'aprobada', porcentaje_comision = ? 
             WHERE id = ? AND rol = 'empresa'"
        );
        return $stmt->execute([$comision, $id]);
    }

    // Rechazar empresa
    public function rechazar($id) {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios 
             SET estado = 'rechazada' 
             WHERE id = ? AND rol = 'empresa'"
        );
        return $stmt->execute([$id]);
    }
}
?>