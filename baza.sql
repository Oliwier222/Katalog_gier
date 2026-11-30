CREATE DATABASE katalog_gier;
USE katalog_gier;

CREATE TABLE gry (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tytul VARCHAR(100) NOT NULL,
    gatunek VARCHAR(50) NOT NULL,
    platforma VARCHAR(50) NOT NULL,
    rok_wydania INT NOT NULL,
    ocena DECIMAL(3,1) NOT NULL
);

INSERT INTO gry (tytul, gatunek, platforma, rok_wydania, ocena)
VALUES
('Minecraft', 'Sandbox', 'PC', 2011, 9.5),
('Wiedźmin 3', 'RPG', 'PC', 2015, 9.8),
('Cyberpunk 2077', 'RPG', 'PC', 2020, 8.5),
('Stardew Valley', 'Symulacja', 'PC', 2016, 9.0),
('The Sims 4', 'Symulacja', 'PC', 2014, 8.0);