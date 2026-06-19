CREATE DATABASE IF NOT EXISTS testdb;
USE testdb;

CREATE TABLE IF NOT EXISTS osoba (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jmeno VARCHAR(50) NOT NULL,
    prijmeni VARCHAR(50) NOT NULL,
    povolani VARCHAR(50) NOT NULL
);

INSERT INTO osoba (jmeno, prijmeni, povolani) VALUES
('Jan', 'Novák', 'Programátor'),
('Petr', 'Svoboda', 'Designér'),
('Eva', 'Dvořáková', 'Manažerka'),
('Anna', 'Černá', 'Analytička'),
('Tomáš', 'Procházka', 'Tester'),
('Lucie', 'Kučerová', 'Účetní'),
('Martin', 'Veselý', 'Vývojář');
