DROP TABLE IF EXISTS items;

CREATE TABLE items (
   id INTEGER PRIMARY KEY AUTOINCREMENT,
   text VARCHAR(255),
   done SMALLINT
);

insert into items (text, done) values ('Item 1', 0);
insert into items (text, done) values ('Item 2', 0);

-- create database from schema
-- sqlite3 items.sqlite < schema.sql