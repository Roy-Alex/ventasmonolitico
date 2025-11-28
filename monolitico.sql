CREATE DATABASE monolitico;
USE monolitico;

CREATE TABLE escuela(
	idescuela int AUTO_INCREMENT PRIMARY KEY,
    nombre varchar(100),
    descricion varchar(150)
);

CREATE TABLE especialidad(
	idespecialidad int AUTO_INCREMENT PRIMARY KEY,
    nombre varchar(100),
    descripcion varchar(150),
    idescuela int,
    FOREIGN KEY (idescuela) REFERENCES escuela(idescuela)
);
