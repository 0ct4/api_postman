<?php

// Modelo que representa la estructura y operaciones de un producto
class Product {
    // Propiedades de la clase
    private $conn;  // Conexión a la base de datos
    private $table_name = "productos";  // Nombre de la tabla

    // Atributos del producto
    public $id;
    public $nombre;
    public $descripcion;
    public $precio;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($db) {
        $this->conn = $db;
    }

    // Inserta un nuevo producto en la base de datos
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nombre=:nombre, descripcion=:descripcion, precio=:precio";
        $stmt = $this->conn->prepare($query);

        // Sanitizar datos para prevenir inyección XSS
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = htmlspecialchars(strip_tags($this->precio));

        // Vincular parámetros con valores
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":precio", $this->precio);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Recupera todos los productos de la base de datos
    public function read() {
        $query = "SELECT id, nombre, descripcion, precio FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Actualiza los datos de un producto existente por su ID
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nombre = :nombre, descripcion = :descripcion, precio= :precio WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Sanitizar datos para prevenir inyección XSS
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Vincular parámetros con valores
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Elimina un producto de la base de datos por su ID
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Sanitizar ID para prevenir inyección SQL
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
