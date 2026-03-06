CREATE DATABASE IF NOT EXISTS caja;
USE caja;
CREATE TABLE IF NOT EXISTS tabla(
    id int auto_increment primary key,
    tipo_de_sangre varchar(100),
    edad varchar(100),
    apellido varchar(100),
    nombre varchar(3)
);