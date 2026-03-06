CREATE DATABASE IF NOT EXISTS registro_de_personas;
USE registro_de_personas;
CREATE TABLE IF NOT EXISTS usuario(
    id int auto_increment primary key,
    nombre varchar(100),
    correo varchar(100),
    edad varchar(3)
);