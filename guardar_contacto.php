<?php
// Función para conectar a la base de datos
function conectarDB() {
    $host = "localhost";
    $user = "root";        // Cambia esto por tu usuario de MySQL
    $password = "";        // Cambia esto por tu contraseña de MySQL
    $database = "neuratech"; // Nombre de la base de datos

    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    return $conn;
}

// Función para guardar el contacto
function guardarContacto($nombre, $email, $mensaje) {
    $conn = conectarDB();
    $fecha = date("Y-m-d H:i:s");

    $sql = "INSERT INTO contactos (nombre, email, mensaje, fecha) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $nombre, $email, $mensaje, $fecha);
        
        if ($stmt->execute()) {
            $resultado = "¡Mensaje enviado correctamente!";
        } else {
            $resultado = "Error al enviar el mensaje: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        $resultado = "Error en la preparación de la consulta: " . $conn->error;
    }

    $conn->close();
    return $resultado;
}

// Verificar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $mensaje = trim($_POST["message"]);

    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        echo guardarContacto($nombre, $email, $mensaje);
    } else {
        echo "Por favor, completa todos los campos.";
    }
} else {
    echo "Acceso no autorizado.";
}
?>