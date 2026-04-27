<?php
// Cargar configuración de base de datos
require_once 'config.php';

$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

// Procesar el formulario cuando se envíe
$mensaje_enviado = "";
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    $nombre = $_POST['name'];
    $email = $_POST['email'];
    $mensaje = $_POST['message'];

    $sql = "INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";
    
    if (mysqli_query($enlace, $sql)) {
        $mensaje_enviado = "¡Mensaje enviado correctamente!";
    } else {
        $mensaje_enviado = "Error: " . mysqli_error($enlace);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - NEURATECH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.html" class="logo">
            <span>NEURATECH</span>
        </a>
        <nav class="nav-menu">
            <ul>
                <li><a href="inicio.html">Inicio</a></li>
                <li><a href="Servicios.html">Servicios</a></li>
                <li><a href="Contactanos.html">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main class="content-container contact-page">
        <section class="hero">
            <h1>Contáctanos</h1>
            <p>¿Tienes dudas o quieres trabajar con nosotros? Completa el formulario y te responderemos pronto.</p>
        </section>

        <section class="contact-card">
            <div class="contact-form">
                <h2>Enviar mensaje</h2>
                
                <?php if ($mensaje_enviado): ?>
                    <div class="mensaje-resultado"><?php echo $mensaje_enviado; ?></div>
                <?php endif; ?>

                <form action="index.php" method="POST">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" placeholder="Tu nombre" required>

                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" required>

                    <label for="message">Mensaje</label>
                    <textarea id="message" name="message" rows="6" placeholder="Escribe tu mensaje aquí..." required></textarea>

                    <button type="submit">Enviar</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 NEURATECH - Todos los derechos reservados</p>
    </footer>
</body>
</html><?php
$servidor = "localhost";
$usuario = "root"; // Cambia esto por tu usuario de MySQL
$clave = ""; // Cambia esto por tu contraseña de MySQL
$baseDatos = "NEURAT"; 

$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

// Procesar el formulario cuando se envíe
$mensaje_enviado = "";
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    $nombre = $_POST['name'];
    $email = $_POST['email'];
    $mensaje = $_POST['message'];

    $sql = "INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";
    
    if (mysqli_query($enlace, $sql)) {
        $mensaje_enviado = "¡Mensaje enviado correctamente!";
    } else {
        $mensaje_enviado = "Error: " . mysqli_error($enlace);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - NEURATECH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.html" class="logo">
            <span>NEURATECH</span>
        </a>
        <nav class="nav-menu">
            <ul>
                <li><a href="inicio.html">Inicio</a></li>
                <li><a href="Servicios.html">Servicios</a></li>
                <li><a href="Contactanos.html">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main class="content-container contact-page">
        <section class="hero">
            <h1>Contáctanos</h1>
            <p>¿Tienes dudas o quieres trabajar con nosotros? Completa el formulario y te responderemos pronto.</p>
        </section>

        <section class="contact-card">
            <div class="contact-form">
                <h2>Enviar mensaje</h2>
                
                <?php if ($mensaje_enviado): ?>
                    <div class="mensaje-resultado"><?php echo $mensaje_enviado; ?></div>
                <?php endif; ?>

                <form action="index.php" method="POST">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" placeholder="Tu nombre" required>

                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" required>

                    <label for="message">Mensaje</label>
                    <textarea id="message" name="message" rows="6" placeholder="Escribe tu mensaje aquí..." required></textarea>

                    <button type="submit">Enviar</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 NEURATECH - Todos los derechos reservados</p>
    </footer>
</body>
</html><?php
$servidor = "localhost";
$usuario = "root"; // Cambia esto por tu usuario de MySQL
$clave = ""; // Cambia esto por tu contraseña de MySQL
$baseDatos = "NEURAT"; 

$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

// Procesar el formulario cuando se envíe
$mensaje_enviado = "";
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    $nombre = $_POST['name'];
    $email = $_POST['email'];
    $mensaje = $_POST['message'];

    $sql = "INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";
    
    if (mysqli_query($enlace, $sql)) {
        $mensaje_enviado = "¡Mensaje enviado correctamente!";
    } else {
        $mensaje_enviado = "Error: " . mysqli_error($enlace);
    }
}
?>

