create DATABASE covoitgo;
USE covoitgo;

-- table utilisateurs
create table users (
    id int primary key AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(250) NOt NULL UNIQUE,
    phone VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL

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