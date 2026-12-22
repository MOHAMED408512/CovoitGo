-- Active: 1797347402194@@127.0.0.1@3306@mysql
USE covoitgo;




-- table utilisateurs
create table users (
    id int primary key AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(250) NOt NULL UNIQUE,
    phone VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL

);


create table trips (
    id int PRIMARY KEY AUTO_INCREMENT,
    driver_id int not NULL,
    departure_city VARCHAR(100) not NULL,
    arrival_city VARCHAR(100) not null,
    trip_date date not NULL,
    trip_time time not null,
    price int not NULL,
    seats_total int not NULL,
    Foreign Key (driver_id) REFERENCES users(id) -- driver 5assu ykun user mn users

);



create table reservations (
    id int PRIMARY key AUTO_INCREMENT,
    trip_id int not NULL,
    passenger_id int not NULL,
    seats_reserved int not null,
    status VARCHAR(20) not null DEFAULT "en attente", -- ila m3tetx status par defaut itds pending
    Foreign key (trip_id) REFERENCES trips(id),
    Foreign Key (passenger_id) REFERENCES users(id)
);



create table reviews (
    id int primary key AUTO_INCREMENT,
    reservation_id int not null unique,
    note int not null,
    comment varchar(400),
    Foreign Key (reservation_id) REFERENCES reservations(id)
);

