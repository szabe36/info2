drop table if exists bekuldes;
drop table if exists olvaso;


create table olvaso(
id int auto_increment primary key,
nev varchar(50),
email varchar(50),
varos varchar(50)
);

create table bekuldes(
id int auto_increment primary key,
cim varchar(50),
leiras varchar(500),
ev date,
olvaso_id int,
alapot varchar(20),
FOREIGN KEY (olvaso_id) REFERENCES olvaso(id)
);

INSERT INTO olvaso(id,nev,email.varos) values
(1,"Horn David","horn.david@pelda.hu","Debrecen"),
(2,"Kiss Laura","kiss.laura@pelda.hu",Szeged);

Insert into bekuldes (olvaso_id,cim,leiras,ev,alapot) values
(1,"Kerekparutak kiterjesztese","Kerjuk, a varosi kerekparutakat terjeszek ki a belvarosi utcakra is","2024-11-01","uj"),
(1,"Kozponti nyilvanos Wi-Fi","Ingyenes nyilvanos Wi-Fi hotspotokat javasoltak a belvarosi tereken","2024-11-05","fogadva"),
(2,"Kozossegi kert program","Kozossegi kerteket letesiteni a varosban uresen allo tereken","2024-11-08","uj");