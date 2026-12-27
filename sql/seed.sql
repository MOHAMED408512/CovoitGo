
use covoitgo;


insert into users (name, email, phone, password) VALUES
('Lightning mqueen', 'lightning@gmail.com',    '0655667788', '$2y$10$qIPjrwv59ZSfp6TZskMxFOl0C.oMzEcf0gSgyCMvqesvHv.oBgL4i'),
('Brad pitt',        'braddpitt@gmail.com',    '0688725681', '$2y$10$TOTmO5sdYgm6TIkVjr2LIOkViI5NU3CyFqyfZ.jcBXK7hAy1goARy'),
('Jackson storm',    'jacksonstorm@gmail.com', '0672561209', '$2y$10$wbl87A7gogzjStSpyc7uDeBrj4y/U2ABZvFnpEoRd1JVWWGa/edn2'),
('Mohamed harry',    'sdhmdharrt@gmail.com',   '0677994455', '$2y$10$sKpBy2y88.ZY8uFiW9/D1uJ9pkBAO01sRm15h71nq6WnychXCHMxy'),
('Jacob elordi',     'jacobelordi@gmail.com',  '0600990099', '$2y$10$95ReRtBy2MHrv7Et9ujJb.TQ8SxWqy08aM4DR9NVxmqqT9NrfEV/C');


INSERT into trips (driver_id, departure_city, arrival_city, trip_date, trip_time, price, seats_total) VALUES
(1, 'Casablanca', 'Marrakech', '2026-12-10', '08:00:00', 100, 4),
(1, 'Casablanca', 'Rabat',  '2027-01-12', '17:30:00', 40,  3),
(2, 'Rabat',      'Tanger', '2026-12-15', '09:00:00', 70,  4),
(3, 'Marrakech',  'Safi', '2027-01-18', '10:00:00', 80,  3),
(4, 'Fes',        'Casablanca','2027-01-20', '07:30:00', 120, 4),
(5, 'Tanger',     'Casablanca','2026-12-10', '14:00:00', 110, 3);



insert into reservations (trip_id , passenger_id , seats_reserved, status) VALUES
(1, 2, 1, 'confirmee'),
(1, 3, 2, 'confirmee'),
(2, 4, 1, 'en_attente'),
(3, 1, 2, 'confirmee'),
(3, 5, 1, 'annulee'),
(4, 1, 1, 'en_attente'),
(5, 2, 3, 'confirmee'),
(6, 1, 2, 'confirmee');




insert into reviews(reservation_id , note, comment) VALUES
(8, 5, 'Trajet mzyan, conducteur nady'),
(1, 4, 'Bon voyage, ghir chwiya d trrafic'),
(4, 3, 'mauvais mauvais !!');






-- trip 9dim (fat) bach njerrbo les avis

-- INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_time, price, seats_total)
-- VALUES (3, 'Safi', 'Rabat', '2026-12-01', '09:00:00', 75, 3);

-- Lightning (user 1) rkeb fih


-- INSERT INTO reservations (trip_id, passenger_id, seats_reserved, status)
-- VALUES (LAST_INSERT_ID(), 1, 1, 'confirmee');