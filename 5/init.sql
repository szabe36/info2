drop table if exists verseny;
drop table if exists sportolo;


create table sportolo (
id int auto_increment primary key,
ev date,
nemzet varchar(50),
nev varchar(50)
);

create table verseny (
id int auto_increment primary key,
sportolo_id int,
vnev varchar(50),
hely int,
FOREIGN KEY (sportolo_id) REFERENCES sportolo(id)
);


Insert into sportolo (id,nev,ev,nemzet) values
(1,"Usain Bolt","1986-08-21","Jamaicai"),
(2,"Novak Djokovic","1987-05-22","Szerb"),
(3,"Hosszu Katinka","1989-05-03","Magyar")

insert into verseny (sportolo_id,vnev,hely) values
(2,"Australian Open",1),
(2,"Wimbledon",3),
(3,"200m vegyes Eurpa-bajnoksag",1),
(3,"400m vegyes Vilagbajnoksag",1),
(3,"200m hat US Open",2),
