-- Base de datos: lacuponera
CREATE DATABASE IF NOT EXISTS lacuponera CHARACTER SET utf8 COLLATE utf8_general_ci;
USE lacuponera;

-- Tabla: usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    clave VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL,
    estado VARCHAR(20) NOT NULL,
    nombre VARCHAR(100),
    apellidos VARCHAR(100),
    dui VARCHAR(15),
    fecha_nacimiento DATE,
    nit VARCHAR(30),
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    porcentaje_comision DECIMAL(5,2),
    token_recuperacion VARCHAR(255),
    token_expiracion DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla: ofertas
CREATE TABLE IF NOT EXISTS ofertas (
    id_oferta INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    precio_regular DECIMAL(10,2) NOT NULL,
    precio_oferta DECIMAL(10,2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    fecha_limite_canje DATE NOT NULL,
    cantidad_cupones INT,
    descripcion TEXT,
    estado VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_empresa) REFERENCES usuarios(id)
);

-- Tabla: cupones
CREATE TABLE IF NOT EXISTS cupones (
    id_cupon INT AUTO_INCREMENT PRIMARY KEY,
    id_oferta INT NOT NULL,
    id_cliente INT NOT NULL,
    codigo_unico VARCHAR(100) NOT NULL,
    fecha_compra DATETIME,
    FOREIGN KEY (id_oferta) REFERENCES ofertas(id_oferta),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
);

-- Tabla: compras
CREATE TABLE IF NOT EXISTS compras (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_cupon INT NOT NULL,
    num_tarjeta VARCHAR(20) NOT NULL,
    fecha_venc_tarjeta DATE NOT NULL,
    cvv VARCHAR(5) NOT NULL,
    fecha_compra DATETIME,
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id),
    FOREIGN KEY (id_cupon) REFERENCES cupones(id_cupon)
);

-- Tabla: facturas
CREATE TABLE IF NOT EXISTS facturas (
    id_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_compra INT NOT NULL,
    codigo_cupon VARCHAR(100) NOT NULL,
    fecha_emision DATETIME,
    total_pagado DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_compra) REFERENCES compras(id_compra)
);
