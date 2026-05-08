<?php
class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function existeCorreo($correo) {
    $stmt = $this->pdo->prepare(
        "SELECT id FROM usuarios WHERE correo = ?"
    );
    $stmt->execute([$correo]);
    return $stmt->fetch();
}

    public function registrar($data) {
        $sql = "INSERT INTO usuarios (usuario, correo, clave, rol, estado)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['usuario'],
            $data['correo'],
            password_hash($data['clave'], PASSWORD_DEFAULT),
            $data['rol'],
            $data['estado']
        ]);
    }

    public function login($usuario, $clave) {
        $sql = "SELECT * FROM usuarios WHERE usuario = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuario]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($clave, $user['clave'])) {
            return $user;
        }
        return false;
    }

    public function existeUsuario($usuario) {
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE usuario=?");
        $stmt->execute([$usuario]);
        return $stmt->fetch();
    }

    public function registrarCliente($data) {
        $sql = "INSERT INTO usuarios 
        (usuario, correo, clave, rol, estado, nombre, apellidos, dui, fecha_nacimiento)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['usuario'],
            $data['correo'],
            password_hash($data['clave'], PASSWORD_DEFAULT),
            $data['rol'],
            $data['estado'],
            $data['nombre'],
            $data['apellidos'],
            $data['dui'],
            $data['fecha_nacimiento']
        ]);
    } 

    public function registrarEmpresa($data) {
        $sql = "INSERT INTO usuarios 
        (usuario, correo, clave, rol, estado, nombre, nit, direccion, telefono)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['usuario'],
            $data['correo'],
            password_hash($data['clave'], PASSWORD_DEFAULT),
            $data['rol'],
            $data['estado'],
            $data['nombre'],
            $data['nit'],
            $data['direccion'],
            $data['telefono']
        ]);
    }
}
?>