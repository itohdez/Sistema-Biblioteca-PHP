CREATE DATABASE biblioteca;
USE biblioteca;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    sexo VARCHAR(10) NOT NULL,
    tipo ENUM('estudiante', 'profesor') NOT NULL,
    activo BOOLEAN DEFAULT FALSE
);

CREATE TABLE bibliotecarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    codigo_ejemplar VARCHAR(20) NOT NULL,
    categoria_id INT NOT NULL,
    disponible BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    UNIQUE(isbn, codigo_ejemplar)
);

CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    libro_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,   
    fecha_devolucion DATE NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (libro_id) REFERENCES libros(id)
);

INSERT INTO bibliotecarios (usuario, password) VALUES ('admin', '$2y$10$c75bNCTGisLyCYeo1JLBqe713Twphw7wYbhijkSKajzdIZLIfzvR2');