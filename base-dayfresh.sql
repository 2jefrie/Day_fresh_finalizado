create database day_fresh;
use day_fresh;

create table usuarios (
    id_usuario int auto_increment primary key,
    nombre varchar(255) not null,
    correo varchar(255) not null unique,
    contrasena varchar(255) not null,
    fecha_registro timestamp default current_timestamp
);

create table productos (
    id_producto int auto_increment primary key,
    producto varchar(255) not null,
    aroma varchar(255),
    existencia varchar(255),
    precio decimal(10,2) not null,
    imagen varchar(255),
    fecha_registro timestamp default current_timestamp
);

create table pedidos (
    id_pedido int auto_increment primary key,
    productos json not null,
    total decimal(10,2) not null,
    direccion varchar(255) not null,
    nombre varchar(255) not null,
    telefono varchar(50) not null,
    municipio varchar(255) not null,
    tipo_cliente varchar(100) not null,
    fecha_pedido datetime default current_timestamp
);

alter table productos add column estado enum('habilitado', 'inhabilitado') default 'habilitado';
alter table usuarios add column estado enum('habilitado', 'inhabilitado') default 'inhabilitado';


	
insert into usuarios (nombre, correo, contrasena, estado) 
values ('Jefrye', 'jefryechoxom9@gmail.com', 'jh123456', 'habilitado' );

select * from usuarios ;
select * from pedidos ;
select * from productos