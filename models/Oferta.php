<?php
class Oferta {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Todas las ofertas disponibles (para la página principal pública)
    public function getDisponibles() {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, u.nombre AS nombre_empresa
             FROM ofertas o
             JOIN usuarios u ON o.id_empresa = u.id
             WHERE o.estado = 'disponible'
             AND o.fecha_fin >= CURDATE()
             ORDER BY o.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar ofertas por texto (título, empresa o descripción)
    public function buscar($texto) {
        $like = "%" . $texto . "%";
        $stmt = $this->pdo->prepare(
            "SELECT o.*, u.nombre AS nombre_empresa
             FROM ofertas o
             JOIN usuarios u ON o.id_empresa = u.id
             WHERE o.estado = 'disponible'
             AND o.fecha_fin >= CURDATE()
             AND (
                 o.titulo       LIKE ? OR
                 o.descripcion  LIKE ? OR
                 u.nombre       LIKE ?
             )
             ORDER BY o.created_at DESC"
        );
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Una oferta por su ID (para la página de compra)
    public function getById($id) {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, u.nombre AS nombre_empresa
             FROM ofertas o
             JOIN usuarios u ON o.id_empresa = u.id
             WHERE o.id_oferta = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cuántos cupones ya compró un cliente de una misma oferta
    // (límite máximo: 5 según el enunciado)
    public function contarCuponesCliente($id_oferta, $id_cliente) {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM cupones
             WHERE id_oferta = ? AND id_cliente = ?"
        );
        $stmt->execute([$id_oferta, $id_cliente]);
        return (int) $stmt->fetchColumn();
    }
}
?>