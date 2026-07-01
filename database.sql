CREATE DATABASE rrhh_itech;
USE rrhh_itech;

CREATE TABLE empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identidad VARCHAR(20) UNIQUE,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    edad INT,
    tipo_sangre VARCHAR(5),
    sexo VARCHAR(10),
    nacionalidad VARCHAR(50),
    ruta VARCHAR(50),
    correo VARCHAR(100),
    celular VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE perfiles_laborales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empleado_id INT,
    ocupacion VARCHAR(100),
    salario DECIMAL(10,2),
    fecha_inicio DATE,
    fecha_fin DATE NULL,
    es_activo BOOLEAN DEFAULT 1,
    empleado_activo BOOLEAN DEFAULT 1,
    motivo VARCHAR(255) NULL,
    firma TEXT,

    FOREIGN KEY (empleado_id)
    REFERENCES empleados(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
);