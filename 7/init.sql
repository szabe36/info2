drop table if exists allat;

create table allat(
id int auto_increment primary key,
nev varchar(50),
fajta varchar(50));

create table etetes(
id int auto_increment primary key,
ev date,
enev varchar(50),
m int,
allat_id int,
FOREIGN KEY (allat_id) REFERENCES allat(id));

insert into allat (id,nev,fajta)values
(1,"Balu","barnamedve"),
(2,"Julien","gyurusfark maki"),
(3,"Mufasa","oroszlan");

insert into etetes(allat_id,ev,enev,m)values
(1,"2025-11-09","hal",900),
(1,"2025-11-11","zoldseg es gyumolcs",920),
(2,"2025-11-10","gyumolcsmix",150),
(2,"2025-11-11","banan",140),
(3,"2025-11-10","huskeverek",850);