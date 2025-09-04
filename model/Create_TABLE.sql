DROP TABLE Articles;
DROP TABLE USERS;

CREATE TABLE USERS (
id int AUTO_INCREMENT,
name varchar (255) not null,
mail varchar (255) not null,
password varchar(255) not null,
CONSTRAINT idPK PRIMARY KEY (id));


CREATE TABLE Articles(
id int AUTO_INCREMENT,
title varchar(255) NOT NULL,
published_at datetime NOT NULL,
picture varchar(255) NULL,
content text NOT NULL,
user_id int,
constraint articlePK primary key (id),
constraint userFK Foreign key (id) references users(id));
