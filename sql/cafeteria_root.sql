create database if not exists cafeteria;

CREATE USER IF NOT EXISTS 'cafeteria'@'%' IDENTIFIED BY 'Caf3t3r1a!Pl3y4d3s';
GRANT ALL PRIVILEGES ON cafeteria.* TO 'cafeteria'@'%';
FLUSH PRIVILEGES;

use cafeteria;

create table user(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  email varchar(255) not null,
  phone varchar(255) not null,
  password varchar(255) not null
);

create table categoria(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  description varchar(255) not null
);

create table producto(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  description varchar(255) not null,
  price double not null,
  category varchar(255) not null
);

create table empleado(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  phone varchar(255) not null,
  email varchar(255) not null,
  puesto varchar(255) not null
);

create table mesa(
  id integer not null primary key auto_increment,
  numero varchar(255) not null,
  capacidad integer not null,
  ubicacion varchar(255) not null
);

create table pedido(
  id integer not null primary key auto_increment,
  cliente varchar(255) not null,
  producto varchar(255) not null,
  cantidad integer not null,
  estado varchar(255) not null
);

insert into user(name, email, phone, password) values
('Ricardo', 'ricardo@cafeteria.com', '7771234501', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW'),
('Diego', 'diego@cafeteria.com', '7771234502', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW'),
('Oscar', 'oscar@cafeteria.com', '7771234503', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW');

insert into categoria(name, description) values
('Bebidas calientes', 'Café, té, chocolate y espresso'),
('Bebidas frías', 'Frappés, aguas frescas y jugos'),
('Panadería', 'Conchas, cuernos, donas y galletas'),
('Postres', 'Brownies, flan, cheesecake y pay de limón');

insert into producto(name, description, price, category) values
('Café americano', 'Café de olla recién hecho, tamaño mediano', 25.00, 'Bebidas calientes'),
('Capuchino', 'Espresso con leche vaporizada y espuma', 38.00, 'Bebidas calientes'),
('Latte de vainilla', 'Espresso, leche y jarabe de vainilla', 42.00, 'Bebidas calientes'),
('Frappé de oreo', 'Café con hielo, crema batida y galleta oreo', 48.00, 'Bebidas frías'),
('Concha de chocolate', 'Pan dulce tradicional recién horneado', 15.00, 'Panadería'),
('Brownie con nuez', 'Brownie casero con nuez y chocolate', 30.00, 'Postres');

insert into empleado(name, phone, email, puesto) values
('Ana Martínez', '7771234504', 'ana@cafeteria.com', 'Cajera'),
('Luis Herrera', '7771234505', 'luis@cafeteria.com', 'Barista'),
('María López', '7771234506', 'maria@cafeteria.com', 'Repostera');

insert into mesa(numero, capacidad, ubicacion) values
('1', 4, 'Terraza'),
('2', 2, 'Salón interior'),
('3', 6, 'Salón interior');

insert into pedido(cliente, producto, cantidad, estado) values
('Diego Armando', 'Café americano', 2, 'Entregado'),
('Ricardo', 'Capuchino', 1, 'Pendiente'),
('Oscar', 'Brownie con nuez', 3, 'En preparación');
