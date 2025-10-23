CREATE DATABASE forum_wedkarstwo;
USE forum_wedkarstwo;

CREATE TABLE uzytkownicy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE,
    haslo VARCHAR(32)
);

CREATE TABLE watki (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tytul VARCHAR(200),
    autor VARCHAR(50),
    data DATETIME
);

CREATE TABLE posty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    watek_id INT,
    autor VARCHAR(50),
    tresc TEXT,
    data DATETIME
);

INSERT INTO uzytkownicy (login, haslo) VALUES ('admin', '0192023a7bbd73250516f069df18b500');