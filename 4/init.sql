drop table if exists auto;



create table auto (
id int auto_increment primary key,
marka varchar(50),
tip varchar(50),
ev int

);

create table szerviz(
id int auto_increment primary key,
koltseg int,
leiras varchar(100),
auto_id int,
foreign key (auto_id) references auto (id)
);

insert into auto (id,marka,tip,ev) values
(1,'Opel','Astra',2011),
(2,'Ford','Focus',2013),
(3,'Honda','Civic',2019);

insert into szerviz(auto_id,koltseg,leiras) values
(1,'Olajcsere',25000),
(3,'Futomu javitas',10000),
(3,'Akkumlator csere',10000),
(3,'Diagnosztika',10000);