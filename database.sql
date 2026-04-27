-- Estructura de la base de datos para NEURATECH
-- Ejecuta este SQL en tu hosting para crear la tabla

CREATE DATABASE IF NOT EXISTS NEURAT;
USE NEURAT;

CREATE TABLE IF NOT EXISTS contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);