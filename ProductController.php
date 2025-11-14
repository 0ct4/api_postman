<?php

// Controlador que maneja todas las operaciones CRUD para productos
// Orquesta la comunicación entre las solicitudes HTTP y el modelo Product
require_once 'database.php';
require_once 'Product.php';

class ProductController {
    private $db;  // Conexión a la base de datos
    private $product;  // Instancia del modelo Product

    // Inicializa la conexión y el modelo de producto
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    // Valida y crea un nuevo producto a partir de datos JSON
    public function create() {
        // Decodificar los datos JSON enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents("php://input"));

        // Validar que todos los campos requeridos están presentes
        if (!empty($data->nombre) && !empty($data->descripcion) && !empty($data->precio)) {
            // Asignar datos al objeto producto
            $this->product->nombre = $data->nombre;
            $this->product->descripcion = $data->descripcion;
            $this->product->precio = $data->precio;

            // Intentar crear el producto en la base de datos
            if ($this->product->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Producto creado exitosamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo crear el producto."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos."]);
        }
    }

    // Recupera y retorna todos los productos en formato JSON
    public function read() {
        // Obtener los registros de productos
        $stmt = $this->product->read();
        $num = $stmt->rowCount();

        // Si hay productos, construir el array de respuesta
        if ($num > 0) {
            $product_arr = [];
            $product_arr["registros"] = [];

            // Iterar sobre cada fila de resultados
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                // Estructurar cada producto
                $product_item = [
                    "id" => $id,
                    "nombre" => $nombre,
                    "descripcion" => $descripcion,
                    "precio" => $precio,
                ];
                array_push($product_arr["registros"], $product_item);
            }

            http_response_code(200);
            echo json_encode($product_arr);
        } else {
            // Retornar error 404 si no hay productos
            http_response_code(404);
            echo json_encode(["message" => "No se encontraron productos."]);
        }
    }

    // Valida y actualiza un producto existente
    public function update() {
        // Decodificar los datos JSON enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents("php://input"));

        // Validar que todos los campos requeridos están presentes
        if (!empty($data->id) && !empty($data->nombre) && !empty($data->descripcion) && !empty($data->precio)) {
            // Asignar datos al objeto producto
            $this->product->id = $data->id;
            $this->product->nombre = $data->nombre;
            $this->product->descripcion = $data->descripcion;
            $this->product->precio = $data->precio;

            // Intentar actualizar el producto
            if ($this->product->update()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto actualizado exitosamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo actualizar el producto."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos o incorrectos."]);
        }
    }

    // Valida y elimina un producto por su ID
    public function delete() {
        // Decodificar los datos JSON enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents("php://input"));

        // Validar que el ID está presente
        if (!empty($data->id)) {
            // Asignar el ID al objeto producto
            $this->product->id = $data->id;

            // Intentar eliminar el producto
            if ($this->product->delete()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto eliminado exitosamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo eliminar el producto."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos."]);
        }
    }
}
