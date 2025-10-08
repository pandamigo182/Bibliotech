-- =====================================================
-- BIBLIOTECH - Estructura de Base de Datos
-- Versión: 1.0
-- Autor: Edwin Juárez
-- Fecha: 2024-01-20
-- =====================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS bibliotech_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bibliotech_db;

-- =====================================================
-- TABLA: usuarios
-- =====================================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    fecha_nacimiento DATE,
    tipo_usuario ENUM('admin', 'bibliotecario', 'usuario') DEFAULT 'usuario',
    estado ENUM('activo', 'inactivo', 'suspendido') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA: autores
-- =====================================================
CREATE TABLE autores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    bio TEXT,
    fecha_nacimiento DATE,
    fecha_muerte DATE,
    nacionalidad VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_nacionalidad (nacionalidad)
);

-- =====================================================
-- TABLA: categorias
-- =====================================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    slug VARCHAR(120) UNIQUE NOT NULL,
    color VARCHAR(7) DEFAULT '#3498db',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
);

-- =====================================================
-- TABLA: libros
-- =====================================================
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    descripcion TEXT,
    anio_publicacion YEAR,
    numero_paginas INT,
    idioma VARCHAR(10) DEFAULT 'es',
    editorial VARCHAR(150),
    autor_id INT,
    categoria_id INT,
    estado ENUM('disponible', 'prestado', 'mantenimiento', 'perdido') DEFAULT 'disponible',
    ubicacion_fisica VARCHAR(100),
    portada_url VARCHAR(500),
    origen_api VARCHAR(50),
    datos_api JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES autores(id) ON DELETE SET NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    INDEX idx_titulo (titulo),
    INDEX idx_isbn (isbn),
    INDEX idx_estado (estado),
    INDEX idx_autor (autor_id),
    INDEX idx_categoria (categoria_id)
);

-- =====================================================
-- TABLA: prestamos
-- =====================================================
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_limite DATE NOT NULL,
    fecha_devolucion DATE,
    renovaciones INT DEFAULT 0,
    multa DECIMAL(10,2) DEFAULT 0.00,
    estado ENUM('activo', 'finalizado', 'vencido', 'renovado') DEFAULT 'activo',
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_libro (libro_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha_limite (fecha_limite)
);

-- =====================================================
-- TABLA: logs_importacion
-- =====================================================
CREATE TABLE logs_importacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20),
    titulo VARCHAR(255),
    origen VARCHAR(50) NOT NULL,
    payload JSON,
    status ENUM('success', 'error', 'warning') NOT NULL,
    mensaje_error TEXT,
    tiempo_respuesta INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_origen (origen),
    INDEX idx_status (status),
    INDEX idx_fecha (created_at)
);

-- =====================================================
-- VISTA: vista_libros_completa
-- =====================================================
CREATE VIEW vista_libros_completa AS
SELECT 
    l.id,
    l.titulo,
    l.isbn,
    l.descripcion,
    l.anio_publicacion,
    l.numero_paginas,
    l.idioma,
    l.editorial,
    l.estado,
    l.portada_url,
    l.origen_api,
    l.ubicacion_fisica,
    l.created_at,
    l.updated_at,
    a.id as autor_id,
    a.nombre as autor_nombre,
    a.bio as autor_bio,
    a.nacionalidad as autor_nacionalidad,
    c.id as categoria_id,
    c.nombre as categoria_nombre,
    c.slug as categoria_slug,
    c.color as categoria_color
FROM libros l
LEFT JOIN autores a ON l.autor_id = a.id
LEFT JOIN categorias c ON l.categoria_id = c.id;

-- =====================================================
-- DATOS INICIALES
-- =====================================================

-- Insertar categorías por defecto
INSERT INTO categorias (nombre, descripcion, slug, color) VALUES
('Ficción', 'Novelas y cuentos de ficción', 'ficcion', '#e74c3c'),
('No Ficción', 'Libros de hechos reales y ensayos', 'no-ficcion', '#3498db'),
('Ciencia', 'Libros científicos y técnicos', 'ciencia', '#2ecc71'),
('Historia', 'Libros de historia y biografías', 'historia', '#f39c12'),
('Arte', 'Libros de arte, música y cultura', 'arte', '#9b59b6'),
('Educación', 'Libros educativos y académicos', 'educacion', '#1abc9c'),
('Infantil', 'Libros para niños y jóvenes', 'infantil', '#ff6b6b'),
('Clásicos', 'Literatura clásica universal', 'clasicos', '#34495e');

-- Insertar autores por defecto
INSERT INTO autores (nombre, bio, fecha_nacimiento, nacionalidad) VALUES
('Gabriel García Márquez', 'Escritor colombiano, premio Nobel de Literatura 1982', '1927-03-06', 'Colombiana'),
('Miguel de Cervantes', 'Escritor español, autor de Don Quijote de la Mancha', '1547-09-29', 'Española'),
('Jorge Luis Borges', 'Escritor argentino, maestro del cuento fantástico', '1899-08-24', 'Argentina'),
('Federico García Lorca', 'Poeta y dramaturgo español de la Generación del 27', '1898-06-05', 'Española'),
('Isabel Allende', 'Escritora chilena de novelas históricas', '1942-08-02', 'Chilena');

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (nombre, email, password, tipo_usuario) VALUES
('Administrador', 'admin@bibliotech.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- =====================================================

-- Índice compuesto para búsquedas frecuentes
CREATE INDEX idx_libros_busqueda ON libros(titulo, autor_id, categoria_id);
CREATE INDEX idx_prestamos_activos ON prestamos(estado, fecha_limite);

-- =====================================================
-- TRIGGERS PARA AUDITORÍA
-- =====================================================

-- Trigger para actualizar estado del libro al crear préstamo
DELIMITER //
CREATE TRIGGER tr_prestamo_insert 
AFTER INSERT ON prestamos
FOR EACH ROW
BEGIN
    IF NEW.estado = 'activo' THEN
        UPDATE libros SET estado = 'prestado' WHERE id = NEW.libro_id;
    END IF;
END//

-- Trigger para actualizar estado del libro al finalizar préstamo
CREATE TRIGGER tr_prestamo_update 
AFTER UPDATE ON prestamos
FOR EACH ROW
BEGIN
    IF NEW.estado = 'finalizado' AND OLD.estado != 'finalizado' THEN
        UPDATE libros SET estado = 'disponible' WHERE id = NEW.libro_id;
    END IF;
END//
DELIMITER ;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================