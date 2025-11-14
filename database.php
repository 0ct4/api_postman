<?php

// Clase encargada de gestionar la conexión a la base de datos MySQL
class Database {
    // Configuración de conexión a MySQL
    private $host = "localhost";
    private $db_name = "api_postman";
    private $username = "root";
    private $password = "";
    public $conn;

    // Establece la conexión PDO con la base de datos
    public function getConnection() {
        $this->conn = null;

        try {
            // Crear instancia de PDO con las credenciales configuradas
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch (PDOException $exception) {
            // Capturar y mostrar errores de conexión
            echo "Error en la conexión: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
