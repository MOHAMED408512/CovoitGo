-- select tous les trips

select * from trips;



-- Afficher les trajets m3a smiyt l-conducteur


select trips.id , trips.departure_city , trips.arrival_city , users.name as chiffor from trips
INNER JOIN users on trips.driver_id = users.id;




-- from cheapest to most expensive

select * from trips ORDER BY price ASC;




-- kol les users m3a nombre trips

select users.name , trips.id from users left join trips on trips.driver_id = users.id;




-- nombre de trips dyl kola chifor 


select users.name, count(trips.id) as nmbr_trips from users left join trips on trips.driver_id = users.id 
group by users.id , users.name;



-- Additionner les places réservées par trajet

select trips.id, sum(reservations.seats_reserved) as places.reserves from trips left join reservations 
on reservations.trip_id = trips.id
and reservations.status != "annulée"
GROUP BY trips.id;                         -- kol trip bo7do





update trips set price = 20 where id = 1;



