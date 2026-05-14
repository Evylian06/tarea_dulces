<?php
class Order {
    private $conn;
    private $table_name = "membresia";

    public $id_pedido;
    public $id_cliente;
    public $id_producto;
    public $fecha_inicio;
    public $fecha_fin;
    public $cantidad;
    public $total;
    public $estado_pedido;
    public $observaciones;

    public function __construct($db) {
        $this->conn = $db;
    }

    private function listQuery($where = "") {
        return "SELECT m.id_membresia AS id_pedido, m.id_cliente, m.id_plan AS id_producto,
                       c.nombre, c.apellido, p.nombre_plan AS nombre_producto,
                       m.fecha_registro AS fecha_pedido, m.fecha_inicio, m.fecha_fin,
                       1 AS cantidad, m.costo AS total, m.estado AS estado_pedido
                FROM {$this->table_name} m
                JOIN cliente c ON m.id_cliente = c.id_cliente
                JOIN plan p ON m.id_plan = p.id_plan
                {$where}
                ORDER BY m.fecha_registro DESC";
    }

    public function create() {
        $query = "INSERT INTO {$this->table_name}
                 (id_cliente, id_plan, fecha_inicio, fecha_fin, costo, estado, observaciones)
                 VALUES (:id_cliente, :id_plan, :fecha_inicio, :fecha_fin, :costo, :estado, :observaciones)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_cliente", $this->id_cliente);
        $stmt->bindParam(":id_plan", $this->id_producto);
        $stmt->bindParam(":fecha_inicio", $this->fecha_inicio);
        $stmt->bindParam(":fecha_fin", $this->fecha_fin);
        $stmt->bindParam(":costo", $this->total);
        $stmt->bindParam(":estado", $this->estado_pedido);
        $stmt->bindParam(":observaciones", $this->observaciones);
        return $stmt->execute();
    }

    public function readAll() {
        $stmt = $this->conn->prepare($this->listQuery());
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne() {
        $query = "SELECT m.id_membresia AS id_pedido, m.id_cliente, m.id_plan AS id_producto,
                         m.fecha_registro AS fecha_pedido, m.fecha_inicio, m.fecha_fin,
                         1 AS cantidad, m.costo AS total, m.estado AS estado_pedido, m.observaciones,
                         c.nombre, c.apellido, c.dni, c.telefono, c.correo,
                         p.nombre_plan AS nombre_producto, p.tipo AS categoria, p.beneficios AS region_origen,
                         p.precio, p.duracion_dias
                  FROM {$this->table_name} m
                  JOIN cliente c ON m.id_cliente = c.id_cliente
                  JOIN plan p ON m.id_plan = p.id_plan
                  WHERE m.id_membresia = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_pedido);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE {$this->table_name}
                 SET id_cliente = :id_cliente,
                     id_plan = :id_plan,
                     fecha_inicio = :fecha_inicio,
                     fecha_fin = :fecha_fin,
                     costo = :costo,
                     estado = :estado,
                     observaciones = :observaciones
                 WHERE id_membresia = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_cliente", $this->id_cliente);
        $stmt->bindParam(":id_plan", $this->id_producto);
        $stmt->bindParam(":fecha_inicio", $this->fecha_inicio);
        $stmt->bindParam(":fecha_fin", $this->fecha_fin);
        $stmt->bindParam(":costo", $this->total);
        $stmt->bindParam(":estado", $this->estado_pedido);
        $stmt->bindParam(":observaciones", $this->observaciones);
        $stmt->bindParam(":id", $this->id_pedido);
        return $stmt->execute();
    }

    public function updateStatus() {
        $query = "UPDATE {$this->table_name} SET estado = :estado WHERE id_membresia = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":estado", $this->estado_pedido);
        $stmt->bindParam(":id", $this->id_pedido);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM {$this->table_name} WHERE id_membresia = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_pedido);
        return $stmt->execute();
    }

    public function search($keyword) {
        $query = $this->listQuery("WHERE c.nombre LIKE :keyword OR c.apellido LIKE :keyword OR p.nombre_plan LIKE :keyword OR m.id_membresia LIKE :keyword");
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByStatus($status) {
        $query = $this->listQuery("WHERE m.estado = :status");
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
