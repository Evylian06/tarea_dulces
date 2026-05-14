<?php
class User {
    private $conn;
    private $table_name = "usuario";

    public $id_usuario;
    public $nombre_usuario;
    public $correo;
    public $contrasena;
    public $rol;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login() {
        $query = "SELECT id_usuario, nombre_usuario, correo, contrasena, rol, estado 
                 FROM " . $this->table_name . " 
                 WHERE correo = :correo AND estado = 'activo' LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($this->contrasena, $row['contrasena'])) {
            $this->id_usuario = $row['id_usuario'];
            $this->nombre_usuario = $row['nombre_usuario'];
            $this->rol = $row['rol'];
            $this->estado = $row['estado'];
            return true;
        }

        return false;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table_name . " 
                 (nombre_usuario, correo, contrasena, rol, estado) 
                 VALUES (:nombre_usuario, :correo, :contrasena, :rol, :estado)";

        $stmt = $this->conn->prepare($query);

        $this->contrasena = password_hash($this->contrasena, PASSWORD_DEFAULT);
        $this->rol = 'recepcion';
        $this->estado = 'activo';

        $stmt->bindParam(":nombre_usuario", $this->nombre_usuario);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":contrasena", $this->contrasena);
        $stmt->bindParam(":rol", $this->rol);
        $stmt->bindParam(":estado", $this->estado);

        if ($stmt->execute()) {
            $this->id_usuario = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    public function emailExists() {
        $query = "SELECT id_usuario FROM " . $this->table_name . " WHERE correo = :correo LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function usernameExists() {
        $query = "SELECT id_usuario FROM " . $this->table_name . " WHERE nombre_usuario = :nombre_usuario LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre_usuario", $this->nombre_usuario);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getUserById($id) {
        $query = "SELECT id_usuario, nombre_usuario, correo, rol, estado 
                 FROM " . $this->table_name . " 
                 WHERE id_usuario = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id_usuario = $row['id_usuario'];
            $this->nombre_usuario = $row['nombre_usuario'];
            $this->correo = $row['correo'];
            $this->rol = $row['rol'];
            $this->estado = $row['estado'];
            return true;
        }

        return false;
    }
}
?>
