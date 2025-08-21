<?php

// --- 1. Configuración de la Conexión a la Base de Datos ---
// Reemplaza estos valores con los de tu configuración de XAMPP
$servername = "localhost"; // Generalmente es "localhost" en XAMPP
$username = "root";        // El usuario por defecto de MySQL en XAMPP es "root"
$password = "";            // Por defecto, la contraseña está vacía en XAMPP
$dbname = "ventas";        // El nombre de tu base de datos

// --- 2. Crear la Conexión ---
// Se crea un nuevo objeto mysqli para manejar la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Establecer el juego de caracteres a UTF-8 para evitar problemas con tildes y caracteres especiales
$conn->set_charset("utf8");

// --- 3. Verificar la Conexión ---
// Si hay un error en la conexión, el script se detiene y muestra el error.
if ($conn->connect_error) {
    // Es importante usar die() para que el script no continúe si la conexión falla.
    die("Conexión fallida: " . $conn->connect_error);
}

// --- 4. Preparar la Consulta SQL ---
// Se selecciona el id, nombre y email de todos los registros en la tabla "usuarios"
$sql = "SELECT id_usuario, nombre, email FROM usuarios";

// --- 5. Ejecutar la Consulta ---
$result = $conn->query($sql);

// --- 6. Procesar los Resultados ---
// Se crea un array vacío para almacenar los usuarios
$usuarios = array();

// Se verifica si la consulta devolvió alguna fila (registros)
if ($result->num_rows > 0) {
    // Se recorre cada fila del resultado
    // fetch_assoc() convierte cada fila en un array asociativo (ej: ["nombre" => "Juan"])
    while($row = $result->fetch_assoc()) {
        // Cada fila (usuario) se agrega al array $usuarios
        $usuarios[] = $row;
    }
}

// --- 7. Devolver la Respuesta en formato JSON ---
// Se establece la cabecera para indicar que la respuesta es de tipo JSON
header('Content-Type: application/json');

// Se codifica el array de usuarios a una cadena de texto en formato JSON
// JSON_PRETTY_PRINT hace que la salida sea más legible para los humanos (opcional)
echo json_encode($usuarios, JSON_PRETTY_PRINT);

// --- 8. Cerrar la Conexión ---
// Es una buena práctica cerrar siempre la conexión a la base de datos
$conn->close();

?>
