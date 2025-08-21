<?php

// --- 1. Configuración de la Conexión a la Base de Datos ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ventas";

// --- 2. Crear la Conexión ---
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// --- 3. Verificar la Conexión ---
if ($conn->connect_error) {
    // Si la conexión falla, se envía una respuesta de error en JSON.
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Conexión fallida: ' . $conn->connect_error]);
    die();
}

// --- 4. Verificar que la solicitud sea POST ---
// Este servicio solo debe aceptar peticiones POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- 5. Obtener los datos del POST ---
    // Se leen los datos enviados desde la app. Se usa 'isset' para verificar que existan.
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';

    // --- 6. Validar los datos ---
    if (!empty($nombre) && !empty($email)) {

        // --- 7. Preparar la Consulta SQL (Sentencia Preparada) ---
        // Se usa '?' como marcador de posición para evitar inyección SQL.
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");

        // Se asocian las variables a los marcadores de posición. 'ss' significa que ambos son strings.
        $stmt->bind_param("ss", $nombre, $email);

        // --- 8. Ejecutar la consulta y verificar el resultado ---
        if ($stmt->execute()) {
            // Si la inserción fue exitosa.
            $response = ['status' => 'success', 'message' => 'Usuario agregado correctamente.'];
        } else {
            // Si hubo un error en la ejecución.
            $response = ['status' => 'error', 'message' => 'Error al agregar el usuario: ' . $stmt->error];
        }
        // Se cierra la sentencia preparada.
        $stmt->close();
    } else {
        // Si los datos de nombre o email están vacíos.
        $response = ['status' => 'error', 'message' => 'Nombre y email son requeridos.'];
    }
} else {
    // Si el método no es POST.
    $response = ['status' => 'error', 'message' => 'Método de solicitud no válido.'];
}

// --- 9. Devolver la Respuesta en formato JSON ---
header('Content-Type: application/json');
echo json_encode($response);

// --- 10. Cerrar la Conexión ---
$conn->close();

?>
