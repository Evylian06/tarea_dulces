<?php
class Product {
    private $conn;
    private $table_name = "plan";

    public $id_producto;
    public $nombre_producto;
    public $categoria;
    public $region_origen;
    public $precio;
    public $stock;
    public $descripcion;
    public $imagen;

    public function __construct($db) {
        $this->conn = $db;
    }

    private function selectAlias() {
        return "id_plan AS id_producto, nombre_plan AS nombre_producto, tipo AS categoria,
                beneficios AS region_origen, precio, duracion_dias AS stock, descripcion, estado";
    }

    public function create() {
        $query = "INSERT INTO {$this->table_name}
                 (nombre_plan, tipo, beneficios, precio, duracion_dias, descripcion)
                 VALUES (:nombre, :tipo, :beneficios, :precio, :duracion, :descripcion)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $this->nombre_producto);
        $stmt->bindParam(":tipo", $this->categoria);
        $stmt->bindParam(":beneficios", $this->region_origen);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":duracion", $this->stock);
        $stmt->bindParam(":descripcion", $this->descripcion);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT {$this->selectAlias()} FROM {$this->table_name} ORDER BY nombre_plan ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne() {
        $query = "SELECT {$this->selectAlias()} FROM {$this->table_name} WHERE id_plan = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_producto);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nombre_producto = $row['nombre_producto'];
            $this->categoria = $row['categoria'];
            $this->region_origen = $row['region_origen'];
            $this->precio = $row['precio'];
            $this->stock = $row['stock'];
            $this->descripcion = $row['descripcion'];
            $this->imagen = '';
            return true;
        }

        return false;
    }

    public function update() {
        $query = "UPDATE {$this->table_name}
                 SET nombre_plan = :nombre,
                     tipo = :tipo,
                     beneficios = :beneficios,
                     precio = :precio,
                     duracion_dias = :duracion,
                     descripcion = :descripcion
                 WHERE id_plan = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $this->nombre_producto);
        $stmt->bindParam(":tipo", $this->categoria);
        $stmt->bindParam(":beneficios", $this->region_origen);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":duracion", $this->stock);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":id", $this->id_producto);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM {$this->table_name} WHERE id_plan = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_producto);
        return $stmt->execute();
    }

    public function search($keyword) {
        $query = "SELECT {$this->selectAlias()} FROM {$this->table_name}
                 WHERE nombre_plan LIKE :keyword OR tipo LIKE :keyword OR
                       beneficios LIKE :keyword OR descripcion LIKE :keyword
                 ORDER BY nombre_plan ASC";
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($category) {
        $query = "SELECT {$this->selectAlias()} FROM {$this->table_name}
                 WHERE tipo = :category ORDER BY nombre_plan ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category", $category);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        $query = "SELECT DISTINCT tipo FROM {$this->table_name} ORDER BY tipo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function updateStock($quantity) {
        return true;
    }
}
?>
