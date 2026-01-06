<?php
require_once __DIR__ . '/../clases/Db.php';

class CategoriaModel extends Model {
    private $conn;

    public function __construct() {
        $db = new Db();
        $this->conn = $db->getConnection();
    }

    public function obtenerCategorias() {
        $sql = "SELECT * FROM categoria"; // 👈 usa el nombre exacto de tu tabla
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("❌ Error al preparar la consulta: " . $this->conn->error);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Devuelve todas las filas como array asociativo
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            return [];
        }
    }
}

