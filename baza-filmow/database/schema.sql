-- Baza filmów — schemat i dane przykładowe
-- Silnik: MariaDB 10.4 (XAMPP). Zgodne także z MySQL 8.
-- Constraint CHECK (chk_ocena) działa w MariaDB 10.2+ oraz MySQL 8.0.16+.

CREATE DATABASE IF NOT EXISTS baza_filmow
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE baza_filmow;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS recenzje;
DROP TABLE IF EXISTS obsada;
DROP TABLE IF EXISTS aktorzy;
DROP TABLE IF EXISTS filmy;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE filmy (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    tytul VARCHAR(200) NOT NULL,
    rok SMALLINT UNSIGNED NOT NULL,
    gatunek VARCHAR(80) NOT NULL,
    opis TEXT NOT NULL,
    PRIMARY KEY (id),
    INDEX idx_filmy_tytul (tytul),
    INDEX idx_filmy_gatunek (gatunek)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE aktorzy (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    imie VARCHAR(80) NOT NULL,
    nazwisko VARCHAR(80) NOT NULL,
    biografia TEXT NULL,
    PRIMARY KEY (id),
    INDEX idx_aktorzy_nazwisko (nazwisko, imie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE obsada (
    film_id INT UNSIGNED NOT NULL,
    aktor_id INT UNSIGNED NOT NULL,
    rola VARCHAR(120) NOT NULL DEFAULT '',
    PRIMARY KEY (film_id, aktor_id),
    CONSTRAINT fk_obsada_film
        FOREIGN KEY (film_id) REFERENCES filmy (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_obsada_aktor
        FOREIGN KEY (aktor_id) REFERENCES aktorzy (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recenzje (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    film_id INT UNSIGNED NOT NULL,
    autor VARCHAR(80) NOT NULL,
    ocena TINYINT UNSIGNED NOT NULL,
    tresc TEXT NOT NULL,
    utworzono DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT chk_ocena CHECK (ocena BETWEEN 1 AND 10),
    CONSTRAINT fk_recenzje_film
        FOREIGN KEY (film_id) REFERENCES filmy (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_recenzje_film (film_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO filmy (id, tytul, rok, gatunek, opis) VALUES
(1, 'Ida', 2013, 'Dramat',
 'Młoda nowicjuszka w latach 60. poznaje ciotkę i odkrywa rodzinną historię. Kameralny, czarno-biały dramat Pawła Pawlikowskiego.'),
(2, 'Zimna wojna', 2018, 'Dramat / Romans',
 'Historia miłości muzyków na tle powojennej Europy. Relacja pełna namiętności, rozstań i wyborów między wolnością a przynależnością.'),
(3, 'Incepcja', 2010, 'Science fiction',
 'Zespół specjalistów wszczepia idee w sny. Christopher Nolan splata heist, labirynty podświadomości i pytanie o to, co jest snem.'),
(4, 'Parasite', 2019, 'Thriller',
 'Rodzina Kimów wkrada się w życie zamożnego domu Parków. Satyra klasowa Bonga Joon-ho, która przechodzi od komedii do grozy.'),
(5, 'Zielona mila', 1999, 'Dramat',
 'Strażnik więzienny spotyka skazańca o niezwykłym darze. Adaptacja Stephena Kinga w reżyserii Franka Darabonta.'),
(6, 'Whiplash', 2014, 'Dramat',
 'Uczeń perkusji zderza się z bezwzględnym mentorem. Film o ambicji, perfekcji i cenie, jaką płaci się za wielkość.');

INSERT INTO aktorzy (id, imie, nazwisko, biografia) VALUES
(1, 'Agata', 'Trzebuchowska', 'Polska aktorka, debiut w roli tytułowej w filmie Ida.'),
(2, 'Agata', 'Kulesza', 'Aktorka teatralna i filmowa, m.in. Ida i Róża.'),
(3, 'Joanna', 'Kulig', 'Aktorka i wokalistka; międzynarodowe uznanie po Zimnej wojnie.'),
(4, 'Tomasz', 'Kot', 'Aktor filmowy i teatralny, partner Joanny Kulig w Zimnej wojnie.'),
(5, 'Leonardo', 'DiCaprio', 'Amerykański aktor, znany z Incepcji, Titanica i Wilka z Wall Street.'),
(6, 'Joseph', 'Gordon-Levitt', 'Aktor i reżyser, m.in. Incepcja, Looper, (500) Days of Summer.'),
(7, 'Song', 'Kang-ho', 'Ikona kina koreańskiego; główna rola w Parasite.'),
(8, 'Cho', 'Yeo-jeong', 'Koreańska aktorka, rola pani domu w Parasite.'),
(9, 'Tom', 'Hanks', 'Amerykański aktor, dwukrotny laureat Oscara; Zielona mila, Forrest Gump.'),
(10, 'Michael', 'Clarke Duncan', 'Aktor znany z roli Johna Coffeya w Zielonej mili.'),
(11, 'Miles', 'Teller', 'Aktor, rola Andrew w Whiplash.'),
(12, 'J.K.', 'Simmons', 'Charakterystyczny aktor; Oscar za rolę Terence’a Fletchera w Whiplash.');

INSERT INTO obsada (film_id, aktor_id, rola) VALUES
(1, 1, 'Anna / Ida'),
(1, 2, 'Wanda'),
(2, 3, 'Zula'),
(2, 4, 'Wiktor'),
(3, 5, 'Dom Cobb'),
(3, 6, 'Arthur'),
(4, 7, 'Kim Ki-taek'),
(4, 8, 'Park Yeon-kyo'),
(5, 9, 'Paul Edgecomb'),
(5, 10, 'John Coffey'),
(6, 11, 'Andrew Neiman'),
(6, 12, 'Terence Fletcher');

INSERT INTO recenzje (film_id, autor, ocena, tresc) VALUES
(1, 'Marta', 9, 'Surowy obraz i cisza robią więcej niż dialogi. Ida zostaje w głowie na długo po napisach.'),
(1, 'Piotr', 8, 'Kameralne kino, które nie udaje epopei. Świetna Agata Kulesza.'),
(2, 'Ola', 10, 'Muzyka, taniec i zerwane mosty. Najpiękniejszy polski romans, jaki widziałam.'),
(3, 'Bartek', 9, 'Druga i trzecia warstwa snu nadal zaskakują przy kolejnym seansie.'),
(3, 'Nina', 7, 'Efekty i pomysł na plus, postacie trochę schodzą na drugi plan.'),
(4, 'Kasia', 10, 'Przejście z komedii w thriller jest bezbłędne. Zasłużony Oscar.'),
(5, 'Adam', 9, 'Hanks i Duncan — duet, którego nie da się zapomnieć. Emocjonalny nokaut.'),
(6, 'Filip', 10, 'Werble jak młot. Simmons hipnotyzuje, a Teller pokazuje obsesję w każdym geście.');
