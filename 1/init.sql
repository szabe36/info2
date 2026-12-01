drop table if exists koncert;
drop table if exists zenekar;

create	table zenekar (
id int auto_increment primary key,
nev varchar(50),
mufaj varchar(50),
alapitasiev int
);


create table koncert(
id int auto_increment primary key,
zenekar_id int,
hely varchar(50),
nezok int,
foreign key (zenekar_id) references zenekar(id) on delete cascade
);

insert into zenekar (id, nev, mufaj,alapitasiev) values
(1, 'Imagine Dragons','Pop Rock',2008),
(2,'Daft Punk','Elektronikus',1993),
(3,'Metallica','Metal',1981);

insert into koncert(zenekar_id,hely,nezok)values
(2,'Budapest',49000),
(2,'London',49000),
(3,'Madrid',43333),
(3,'Parizs',43333),
(3,'Praga',43333);