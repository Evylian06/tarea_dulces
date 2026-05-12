<?php
class Order {
    private $conn;
    private $table_name = "pedido";

    public $id_pedido;
    public $id_cliente;
    public $id_producto;
    public $fecha_pedido;
    public $cantidad;
    public $total;
    public $estado_pedido;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 (id_cliente, id_producto, cantidad, total, estado_pedido) 
                 VALUES (:id_cliente, :id_producto, :cantidad, :total, :estado_pedido)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_cliente", $this->id_cliente);
        $stmt->bindParam(":id_producto", $this->id_producto);
        $stmt->bindParam(":cantidad", $this->cantidad);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":estado_pedido", $this->estado_pedido);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, 
                        p.fecha_pedido, p.cantidad, p.total, p.estado_pedido
                 FROM " . $this->table_name . " p
                 JOIN cliente c ON p.id_cliente = c.id_cliente
                 JOIN producto_regional pr ON p.id_producto = pr.id_producto
                 ORDER BY p.fecha_pedido DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne() {
        $query = "SELECT p.id_pedido, p.id_cliente, p.id_producto, p.fecha_pedido, 
                        p.cantidad, p.total, p.estado_pedido,
                        c.nombre, c.apellido, c.dni, c.telefono, c.correo,
                        pr.nombre_producto, pr.categoria, pr.region_origen, pr.precio
                 FROM " . $this->table_name . " p
                 JOIN cliente c ON p.id_cliente = c.id_cliente
                 JOIN producto_regional pr ON p.id_producto = pr.id_producto
                 WHERE p.id_pedido = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_pedido);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET id_cliente = :id_cliente, 
                     id_producto = :id_producto, 
                     cantidad = :cantidad, 
                     total = :total, 
                     estado_pedido = :estado_pedido
                 WHERE id_pedido = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_cliente", $this->id_cliente);
        $stmt->bindParam(":id_producto", $this->id_producto);
        $stmt->bindParam(":cantidad", $this->cantidad);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":estado_pedido", $this->estado_pedido);
        $stmt->bindParam(":id", $this->id_pedido);

        return $stmt->execute();
    }

    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " 
                 SET estado_pedido = :estado_pedido
                 WHERE id_pedido = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":estado_pedido", $this->estado_pedido);
        $stmt->bindParam(":id", $this->id_pedido);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_pedido = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_pedido);

        return $stmt->execute();
    }

    public function search($keyword) {
        $query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, 
                        p.fecha_pedido, p.cantidad, p.total, p.estado_pedido
                 FROM " . $this->table_name . " p
                 JOIN cliente c ON p.id_cliente = c.id_cliente
                 JOIN producto_regional pr ON p.id_producto = pr.id_producto
                 WHERE c.nombre LIKE :keyword OR 
                       c.apellido LIKE :keyword OR 
                       pr.nombre_producto LIKE :keyword OR 
                       p.id_pedido LIKE :keyword
                 ORDER BY p.fecha_pedido DESC";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByStatus($status) {
        $query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, 
                        p.fecha_pedido, p.cantidad, p.total, p.estado_pedido
                 FROM " . $this->table_name . " p
                 JOIN cliente c ON p.id_cliente = c.id_cliente
                 JOIN producto_regional pr ON p.id_producto = pr.id_producto
                 WHERE p.estado_pedido = :status
                 ORDER BY p.fecha_pedido DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByDateRange($start_date, $end_date) {
        $query = "SELECT p.id_pedido, c.nombre, c.apellido, pr.nombre_producto, 
                        p.fecha_pedido, p.cantidad, p.total, p.estado_pedido
                 FROM " . $this->table_name . " p
                 JOIN cliente c ON p.id_cliente = c.id_cliente
                 JOIN producto_regional pr ON p.id_producto = pr.id_producto
                 WHERE p.fecha_pedido BETWEEN :start_date AND :end_date
                 ORDER BY p.fecha_pedido DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":start_date", $start_date);
        $stmt->bindParam(":end_date", $end_date);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {
        $stats = [];

        // Total orders
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Orders by status
        $query = "SELECT estado_pedido, COUNT(*) as count 
                 FROM " . $this->table_name . " 
                 GROUP BY estado_pedido";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['by_status'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Total revenue
        $query = "SELECT SUM(total) as revenue FROM " . $this->table_name . " 
                 WHERE estado_pedido != 'cancelado'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'];

        return $stats;
    }
}
?>
