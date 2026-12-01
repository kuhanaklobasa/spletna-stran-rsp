-- Ustvarjanje baze (neobvezno)
CREATE DATABASE IF NOT EXISTS pekarna_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pekarna_db;

-- 1. Tabela Profil
CREATE TABLE Profil (
    eposta VARCHAR(255) PRIMARY KEY,
    Ime VARCHAR(100) NOT NULL,
    Priimek VARCHAR(100) NOT NULL,
    Naslov VARCHAR(255),
    Geslo VARCHAR(255) NOT NULL
);

-- 2. Tabela Naročilo
CREATE TABLE Narocilo (
    ID_narocila INT AUTO_INCREMENT PRIMARY KEY,
    Datum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Sporocilo TEXT,
    eposta_narocnika VARCHAR(255) NOT NULL,
    CONSTRAINT fk_narocilo_profil 
        FOREIGN KEY (eposta_narocnika) REFERENCES Profil(eposta) 
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 3. Tabela Račun (1:1 z Naročilom)
CREATE TABLE Racun (
    ID_placila INT AUTO_INCREMENT PRIMARY KEY,
    Placilno_sredstvo VARCHAR(50) NOT NULL,
    Datum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Vsota DECIMAL(10, 2) NOT NULL,
    ID_narocila INT NOT NULL UNIQUE,
    CONSTRAINT fk_racun_narocilo 
        FOREIGN KEY (ID_narocila) REFERENCES Narocilo(ID_narocila) 
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 4. Tabela Produkt (samostojni katalog)
CREATE TABLE Produkt (
    ID_produkta INT AUTO_INCREMENT PRIMARY KEY,
    Naziv VARCHAR(100) NOT NULL,
    Cena DECIMAL(10, 2) NOT NULL,
    Kalorije INT,
    Sestavine TEXT
);
