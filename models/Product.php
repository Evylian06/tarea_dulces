<?php
class Product {
    private $conn;
    private $table_name = "producto_regional";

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

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 (nombre_producto, categoria, region_origen, precio, stock, descripcion, imagen) 
                 VALUES (:nombre_producto, :categoria, :region_origen, :precio, :stock, :descripcion, :imagen)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre_producto", $this->nombre_producto);
        $stmt->bindParam(":categoria", $this->categoria);
        $stmt->bindParam(":region_origen", $this->region_origen);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":imagen", $this->imagen);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 ORDER BY nombre_producto ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE id_producto = :id LIMIT 1";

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
            $this->imagen = $row['imagen'];
            return true;
        }

        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET nombre_producto = :nombre_producto, 
                     categoria = :categoria, 
                     region_origen = :region_origen, 
                     precio = :precio, 
                     stock = :stock, 
                     descripcion = :descripcion, 
                     imagen = :imagen
                 WHERE id_producto = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre_producto", $this->nombre_producto);
        $stmt->bindParam(":categoria", $this->categoria);
        $stmt->bindParam(":region_origen", $this->region_origen);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":id", $this->id_producto);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_producto = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id_producto);

        return $stmt->execute();
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE nombre_producto LIKE :keyword OR 
                       categoria LIKE :keyword OR 
                       region_origen LIKE :keyword OR 
                       descripcion LIKE :keyword
                 ORDER BY nombre_producto ASC";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStock($limit = 10) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE stock <= 10 
                 ORDER BY stock ASC 
                 LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($category) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE categoria = :category 
                 ORDER BY nombre_producto ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category", $category);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        $query = "SELECT DISTINCT categoria FROM " . $this->table_name . " 
                 ORDER BY categoria ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function updateStock($quantity) {
        $query = "UPDATE " . $this->table_name . " 
                 SET stock = stock + :quantity 
                 WHERE id_producto = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quantity", $quantity);
        $stmt->bindParam(":id", $this->id_producto);

        return $stmt->execute();
    }
}
?>
