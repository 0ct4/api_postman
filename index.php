<?php

// Punto de entrada principal de la API REST
// Maneja todas las solicitudes HTTP (GET, POST, PUT, DELETE)
require_once 'ProductController.php';

// Configurar headers para permitir CORS y respuestas JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Obtener el método HTTP de la solicitud
$method = $_SERVER['REQUEST_METHOD'];
// Instanciar el controlador de productos
$productController = new ProductController();

// Enrutar la solicitud al método correspondiente según el verbo HTTP
switch ($method) {
    case 'POST':
        $productController->create();
        break;

    case 'GET':
        $productController->read();
        break;

    case 'PUT':
        $productController->update();
        break;

    case 'DELETE':
        $productController->delete();
        break;

    default:
        // Retornar error si el método no es permitido
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
