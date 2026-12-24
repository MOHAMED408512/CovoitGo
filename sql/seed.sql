
use covoitgo;


insert into users (name , email , phone , password) VALUES
("Lightning mqueen" ,"lightning@gmail.com" ,"0655667788" , "kachow111"),
("Brad pitt" ,"braddpitt@gmail.com" , "0688725681" , "brad actor1990"),
("Jackson storm" , "jacksonstorm@gmail.com", "0672561209" , "fast as storm"),
("Mohamed harry","sdhmdharrt@gmail.com","0677994455","19751984"),
("Jacob elordi","jacobelordi@gmail.com","0600990099","melbourne66");



INSERT into trips (driver_id, departure_city, arrival_city, trip_date, trip_time, price, seats_total) VALUES
(1, 'Casablanca', 'Marrakech', '2027-01-10', '08:00:00', 100, 4),
(1, 'Casablanca', 'Rabat',  '2027-01-12', '17:30:00', 40,  3),
(2, 'Rabat',      'Tanger', '2027-01-15', '09:00:00', 70,  4),
(3, 'Marrakech',  'Safi', '2027-01-18', '10:00:00', 80,  3),
(4, 'Fes',        'Casablanca','2027-01-20', '07:30:00', 120, 4),
(5, 'Tanger',     'Casablanca','2027-01-13', '14:00:00', 110, 3);



insert into reservations (trip_id , passenger_id , seats_reserved, status) VALUES
(1, 2, 1, 'confirmée'),
(1, 3, 2, 'confirmée'),
(2, 4, 1, 'en_attente'),
(3, 1, 2, 'confirmée'),
(3, 5, 1, 'annulée'),
(4, 1, 1, 'en_attente'),
(5, 2, 3, 'confirmée'),
(6, 1, 2, 'confirmée');




insert into reviews(reservation_id , note, comment) VALUES
(8, 5, 'Trajet mzyan, conducteur nady'),
(1, 4, 'Bon voyage, ghir chwiya d trrafic'),
(4, 3, 'mauvais mauvais !!');