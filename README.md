<!-- Base de Datos — Artesanías
    Este documento describe los pasos para crear la base de datos artesanias, utilizada en el sistema de gestión de productos y sus imágenes.
    El proyecto permite registrar productos artesanales, guardar múltiples imágenes por producto y mostrarlas en la interfaz del sistema.
1. Crear la base de datos -->


CREATE DATABASE artesanias CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE artesanias;

<!-- 2. Crear la tabla producto
    Esta tabla almacena la información principal de cada producto artesanal. -->
CREATE TABLE producto (
  id INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(25) NOT NULL,
  modelo VARCHAR(8),
  artesano VARCHAR(25),
  categoria VARCHAR(15),
  talla VARCHAR(10),
  color VARCHAR(30),
  precio DOUBLE,
  stock INT(3),
  detalles VARCHAR(30),
  PRIMARY KEY (id)
);

<!--3. Crear la tabla imagenes_productos
    Esta tabla guarda las imágenes asociadas a cada producto.
    Cada producto puede tener una o varias imágenes. -->

CREATE TABLE imagenes_productos (
  id INT(11) NOT NULL AUTO_INCREMENT,
  id_producto INT(11) NOT NULL,
  ruta_imagen VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (id_producto) REFERENCES producto(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    rol VARCHAR(50) DEFAULT 'Cliente Contado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);