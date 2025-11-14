<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de API REST PHP</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f4f9; color: #333; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #007bff; text-align: center; margin-bottom: 20px; }
        .section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 6px; }
        .section h2 { margin-top: 0; border-bottom: 2px solid #007bff; padding-bottom: 5px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-right: 10px; }
        button:hover { background-color: #218838; }
        #response-container { margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 4px; white-space: pre-wrap; word-wrap: break-word; }
        .get-button { background-color: #007bff; }
        .get-button:hover { background-color: #0056b3; }
        .put-button { background-color: #ffc107; color: #333; }
        .put-button:hover { background-color: #e0a800; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛠️ Prueba de API REST de Productos</h1>

        <div class="section">
            <h2>➕ POST / PUT (Crear / Actualizar Producto)</h2>
            <p><strong>Nota:</strong> Usa POST para crear (deja el ID vacío). Usa PUT para actualizar (llena el ID).</p>
            
            <label for="id">ID del Producto (Solo para PUT):</label>
            <input type="number" id="id" placeholder="1, 2, 3...">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" placeholder="Ej: Teclado Mecánico" required>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" placeholder="Ej: Switches azules, retroiluminación RGB." required></textarea>

            <label for="precio">Precio:</label>
            <input type="number" step="0.01" id="precio" placeholder="Ej: 45.99" required>
            
            <button onclick="sendData('POST')">Enviar (POST - Crear)</button>
            <button class="put-button" onclick="sendData('PUT')">Enviar (PUT - Actualizar)</button>
        </div>

        <div class="section">
            <h2>📖 GET (Consultar Todos los Productos)</h2>
            <button class="get-button" onclick="getData()">Consultar Registros (GET)</button>
        </div>

        <div class="section">
            <h2>💬 Respuesta de la API</h2>
            <div id="response-container">Esperando una acción...</div>
        </div>

    </div>

    <script>
        // URL del endpoint de la API
        const API_URL = 'http://localhost/api_postman/index.php'; 

        const responseContainer = document.getElementById('response-container');

        // Envía datos al servidor mediante POST (crear) o PUT (actualizar)
        async function sendData(method) {
            const id = document.getElementById('id').value;
            const nombre = document.getElementById('nombre').value;
            const descripcion = document.getElementById('descripcion').value;
            const precio = document.getElementById('precio').value;

            // Construir objeto con los datos del formulario
            const data = {
                nombre: nombre,
                descripcion: descripcion,
                precio: parseFloat(precio) 
            };
            
            // Para PUT, incluir el ID en los datos si está disponible
            if (method === 'PUT' && id) {
                data.id = parseInt(id);
            } else if (method === 'PUT' && !id) {
                responseContainer.innerHTML = '<strong>ERROR:</strong> Debes ingresar un ID para actualizar (PUT).';
                return;
            }

            try {
                responseContainer.innerHTML = `Enviando ${method}...`;
                const response = await fetch(API_URL, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const jsonResponse = await response.json();
                
                // Mostrar respuesta del servidor con estado HTTP
                responseContainer.innerHTML = `
                    <p><strong>Estado HTTP:</strong> ${response.status} (${response.statusText})</p>
                    <p><strong>Cuerpo de la Respuesta:</strong></p>
                    ${JSON.stringify(jsonResponse, null, 2)}
                `;

            } catch (error) {
                responseContainer.innerHTML = '<strong>ERROR de CONEXIÓN:</strong> ' + error.message;
            }
        }

        // Recupera todos los productos del servidor
        async function getData() {
            try {
                responseContainer.innerHTML = 'Consultando datos (GET)...';
                const response = await fetch(API_URL, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                const jsonResponse = await response.json();

                // Mostrar respuesta del servidor con estado HTTP
                responseContainer.innerHTML = `
                    <p><strong>Estado HTTP:</strong> ${response.status} (${response.statusText})</p>
                    <p><strong>Cuerpo de la Respuesta:</strong></p>
                    ${JSON.stringify(jsonResponse, null, 2)}
                `;

            } catch (error) {
                responseContainer.innerHTML = '<strong>ERROR de CONEXIÓN:</strong> ' + error.message;
            }
        }
    </script>
</body>
</html>