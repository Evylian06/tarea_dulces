<?php
class Client {
    private $conn;
    private $table_name = "cliente";

    public $id_cliente;
    public $nombre;
    public $apellido;
    public $dni;
    public $telefono;
    public $direccion;
    public $correo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 (nombre, apellido, dni, telefono, direccion, correo) 
                 VALUES (:nombre, :apellido, :dni, :telefono, :direccion, :correo)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":direccion", $this->direccion);
        $stmt->bindParam(":correo", $this->correo);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 ORDER BY apellido, nombre ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE id_cliente = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_cliente);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nombre = $row['nombre'];
            $this->apellido = $row['apellido'];
            $this->dni = $row['dni'];
            $this->telefono = $row['telefono'];
            $this->direccion = $row['direccion'];
            $this->correo = $row['correo'];
            return true;
        }

        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET nombre = :nombre, 
                     apellido = :apellido, 
                     dni = :dni, 
                     telefono = :telefono, 
                     direccion = :direccion, 
                     correo = :correo
                 WHERE id_cliente = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":direccion", $this->direccion);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":id", $this->id_cliente);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_cliente = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_cliente);

        return $stmt->execute();
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE nombre LIKE :keyword OR 
                       apellido LIKE :keyword OR 
                       dni LIKE :keyword OR 
                       correo LIKE :keyword
                 ORDER BY apellido, nombre ASC";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function dniExists() {
        $query = "SELECT id_cliente FROM " . $this->table_name . " 
                 WHERE dni = :dni AND id_cliente != :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":id", $this->id_cliente);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function emailExists() {
        $query = "SELECT id_cliente FROM " . $this->table_name . " 
                 WHERE correo = :correo AND id_cliente != :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":id", $this->id_cliente);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>
