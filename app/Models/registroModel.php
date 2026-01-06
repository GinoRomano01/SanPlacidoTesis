<?php

require_once __DIR__ . '/../clases/Db.php';
class RegistroModel extends Model {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function obtenerTiposDni() {
        $stmt = $this->pdo->query("SELECT Id, Nombre FROM TipodeDni");
        return $stmt->fetchAll();
    }

    public function obtenerLocalidades() {
        $stmt = $this->pdo->query("SELECT Id, Nombre FROM Localidad");
        return $stmt->fetchAll();
    }

    public function obtenerTiposDomicilio() {
        $stmt = $this->pdo->query("SELECT Id, Nombre FROM TipoDomicilio");
        return $stmt->fetchAll();
    }

    public function dniExiste($dni) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Clientes WHERE DNI = ?");
        $stmt->execute([$dni]);
        return $stmt->fetchColumn() > 0;
    }

    public function correoExiste($correo) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Usuario WHERE CorreoElectronico = ?");
        $stmt->execute([$correo]);
        return $stmt->fetchColumn() > 0;
    }

    public function guardarDomicilio($datos) {
        $sql = "INSERT INTO Domicilio (Calle, Numero, Country, Departamento, Barrio, Piso, numeroPiso, IdTipoDomicilio)
                VALUES (:Calle, :Numero, :Country, :Departamento, :Barrio, :Piso, :numeroPiso, :IdTipoDomicilio)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':Calle' => $datos['Calle'],
            ':Numero' => $datos['Numero'],
            ':Country' => $datos['Country'],
            ':Departamento' => $datos['Departamento'],
            ':Barrio' => $datos['Barrio'],
            ':Piso' => $datos['Piso'],
            ':numeroPiso' => $datos['numeroPiso'],
            ':IdTipoDomicilio' => $datos['IdTipoDomicilio']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function guardarCliente($datos) {
        $sql = "INSERT INTO Clientes (DNI, Nombre, Apellido, Telefono, IdLocalidad, IdTipodeDni, IdDomicilio, IdTipoDomicilio)
                VALUES (:DNI, :Nombre, :Apellido, :Telefono, :IdLocalidad, :IdTipodeDni, :IdDomicilio, :IdTipoDomicilio)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':DNI' => $datos['DNI'],
            ':Nombre' => $datos['Nombre'],
            ':Apellido' => $datos['Apellido'],
            ':Telefono' => $datos['Telefono'],
            ':IdLocalidad' => $datos['IdLocalidad'],
            ':IdTipodeDni' => $datos['IdTipodeDni'],
            ':IdDomicilio' => $datos['IdDomicilio'],
            ':IdTipoDomicilio' => $datos['IdTipoDomicilio']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function guardarUsuario($datos) {
        $sql = "INSERT INTO Usuario (NombredeUsuario, Contraseña, CorreoElectronico, IdTipodeUsuario, IdTipodeRol, IdCliente, Confirmado)
                VALUES (:NombredeUsuario, :Contrasena, :CorreoElectronico, 2, 2, :IdCliente, 0)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':NombredeUsuario' => $datos['NombredeUsuario'],
            ':Contrasena' => $datos['Contraseña'], // usamos clave diferente para evitar problemas con ñ
            ':CorreoElectronico' => $datos['CorreoElectronico'],
            ':IdCliente' => $datos['IdCliente']
        ]);
        return $this->pdo->lastInsertId();
    }

    // 🔹 Método para registrar cliente y usuario
    public function registrarClienteYUsuario($cliente, $usuario){
        try {
            $this->pdo->beginTransaction();

            // Datos de domicilio
            $domicilioDatos = [
                'Calle' => $cliente['Calle'] ?? null,
                'Numero' => $cliente['Numero'] ?? null,
                'Country' => $cliente['Country'] ?? null,
                'Departamento' => $cliente['Departamento'] ?? null,
                'Barrio' => $cliente['Barrio'] ?? null,
                'Piso' => $cliente['Piso'] ?? null,
                'numeroPiso' => $cliente['numeroPiso'] ?? null,
                'IdTipoDomicilio' => $cliente['IdTipoDomicilio'] ?? null
            ];

            $idDomicilio = $this->guardarDomicilio($domicilioDatos);

            // Datos del cliente
            $clienteDatos = [
                'DNI' => $cliente['DNI'] ?? null,
                'Nombre' => $cliente['Nombre'] ?? null,
                'Apellido' => $cliente['Apellido'] ?? null,
                'Telefono' => $cliente['Telefono'] ?? null,
                'IdLocalidad' => $cliente['IdLocalidad'] ?? null,
                'IdTipodeDni' => $cliente['IdTipodeDni'] ?? null,
                'IdDomicilio' => $idDomicilio,
                'IdTipoDomicilio' => $cliente['IdTipoDomicilio'] ?? null
            ];

            $idCliente = $this->guardarCliente($clienteDatos);

            // Datos del usuario
            $usuarioDatos = [
                'NombredeUsuario' => $usuario['NombredeUsuario'] ?? null,
                'Contraseña' => $usuario['Contraseña'] ?? null,
                'CorreoElectronico' => $usuario['CorreoElectronico'] ?? null,
                'IdCliente' => $idCliente
            ];

            $this->guardarUsuario($usuarioDatos);

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("❌ Error general al registrar cliente y usuario: " . $e->getMessage());
            return false;
        }
    }
}


?>