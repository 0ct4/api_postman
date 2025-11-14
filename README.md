# 💻 API REST de Productos con PHP y MySQL

📋 **Descripción**
Sistema de interfaz de programación de aplicaciones (API) que permite la gestión completa (CRUD: Crear, Leer, Actualizar, Eliminar) de productos almacenados en una base de datos MySQL. El proyecto sigue el patrón **MVC** (Modelo-Vista-Controlador) y utiliza PHP con Programación Orientada a Objetos (POO).

## 🚀 Características Principales

* ✅ **CRUD Completo**: Implementación de los métodos **POST**, **GET**, **PUT** y **DELETE**.
* 🛡️ **Seguridad**: Uso de **consultas preparadas con PDO** (PHP Data Objects) para prevenir inyecciones SQL.
* 🚦 **Control de Errores**: Uso de códigos de respuesta HTTP (`200`, `201`, `400`, `503`) para un manejo de errores robusto.
* ⚡ **Centralización**: El archivo `index.php` centraliza todas las peticiones a través de una estructura `switch` basada en el método HTTP.
* 🧪 **Testing Friendly**: Incluye el archivo `formulario_de_prueba.php` para testeo rápido vía navegador.

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 7.4+ (Programación Orientada a Objetos)
* **Base de datos:** MySQL / MariaDB
* **Conexión:** PDO (PHP Data Objects)
* **Herramienta de Prueba:** Postman / Fetch API (en el formulario de prueba)

## 📁 Estructura del Proyecto

```
api_postman/
├── index.php                  // Punto de entrada: Centraliza las peticiones HTTP
├── ProductController.php      // Controlador: Maneja la lógica de solicitudes
├── Product.php                // Modelo: Lógica CRUD y consultas SQL con PDO
├── database.php               // Conexión a la base de datos MySQL
├── productos.sql              // Script SQL para crear tabla y datos iniciales
├── formulario_de_prueba.php   // Interfaz HTML/JS para probar la API
└── README.md                  // Este archivo
```

## ⚙️ Configuración e Instalación

### Prerrequisitos

* Servidor web Apache y MySQL (se recomienda XAMPP/WAMPP).

### Configuración de la Base de Datos

1.  Crea una base de datos en tu servidor MySQL (ej: phpMyAdmin) con el nombre **`api_postman`**.
2.  Importa el script **`productos.sql`** dentro de esta base de datos para crear la tabla `productos` y cargar los datos iniciales.
3.  Verifica las credenciales en `database.php`:
    ```php
    private $db_name = "api_postman";
    private $username = "root";
    private $password = ""; 
    ```
    Asegúrate de que coincidan con tu configuración local.

### URL Base del Endpoint

Una vez configurado en el servidor web (ej: `htdocs/api_postman`), la URL de tu API es:

`http://localhost/api_postman/index.php`

## 🧭 Métodos de la API

Todas las peticiones deben usar la **URL Base** y enviar los datos en formato **JSON** (Content-Type: application/json).

| Método | Endpoint | Descripción | Ejemplo de Cuerpo (Body) |
| :--- | :--- | :--- | :--- |
| **GET** | `/index.php` | Lista todos los productos. | *(N/A)* |
| **POST** | `/index.php` | Crea un nuevo producto. | `{"nombre": "Teclado", "descripcion": "Mecánico", "precio": 45.99}` |
| **PUT** | `/index.php` | Actualiza un producto. | `{"id": 1, "nombre": "Teclado RGB", "descripcion": "Actualizada", "precio": 55.00}` |
| **DELETE** | `/index.php` | Elimina un producto. | `{"id": 5}` |

---

Universidad Tecnológica
Facultad de Ingeniería en Sistemas
Ingeniería Web - II Semestre 2025  
Instructor: Ing. Irina Fong

👥 Autores
- Frauca, Octavio 8-1010-1989
- Carrion, Arelys 8-994-1678

📝 Notas del Trabajo
- Desarrollado como práctica de laboratorio
- Implementa buenas prácticas de programación
- Código documentado y estructurado
- Compatible con estándares web modernos