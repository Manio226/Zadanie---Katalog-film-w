<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function sredniaOcen(int $filmId): ?float
{
    $stmt = db()->prepare('SELECT AVG(ocena) AS srednia FROM recenzje WHERE film_id = :id');
    $stmt->execute(['id' => $filmId]);
    $value = $stmt->fetchColumn();

    return $value === null ? null : (float) $value;
}

/** @return list<array<string, mixed>> */
function listaFilmow(?string $q = null): array
{
    $sql = 'SELECT f.id, f.tytul, f.rok, f.gatunek, f.opis,
                   ROUND(AVG(r.ocena), 1) AS srednia,
                   COUNT(r.id) AS liczba_recenzji
            FROM filmy f
            LEFT JOIN recenzje r ON r.film_id = f.id';
    $params = [];

    if ($q !== null && $q !== '') {
        $sql .= ' WHERE f.tytul LIKE :q1 OR f.gatunek LIKE :q2 OR f.opis LIKE :q3';
        $like = '%' . $q . '%';
        $params['q1'] = $like;
        $params['q2'] = $like;
        $params['q3'] = $like;
    }

    $sql .= ' GROUP BY f.id, f.tytul, f.rok, f.gatunek, f.opis ORDER BY f.rok DESC, f.tytul';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

/** @return array<string, mixed>|null */
function znajdzFilm(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM filmy WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

/** @return list<array<string, mixed>> */
function obsadaFilmu(int $filmId): array
{
    $stmt = db()->prepare(
        'SELECT a.id, a.imie, a.nazwisko, o.rola
         FROM obsada o
         JOIN aktorzy a ON a.id = o.aktor_id
         WHERE o.film_id = :id
         ORDER BY a.nazwisko, a.imie'
    );
    $stmt->execute(['id' => $filmId]);

    return $stmt->fetchAll();
}

/** @return list<array<string, mixed>> */
function recenzjeFilmu(int $filmId): array
{
    $stmt = db()->prepare(
        'SELECT id, autor, ocena, tresc, utworzono
         FROM recenzje
         WHERE film_id = :id
         ORDER BY utworzono DESC'
    );
    $stmt->execute(['id' => $filmId]);

    return $stmt->fetchAll();
}

/** @return array{ok: bool, bledy: list<string>} */
function dodajRecenzje(int $filmId, string $autor, int $ocena, string $tresc): array
{
    $bledy = [];
    $autor = trim($autor);
    $tresc = trim($tresc);

    if (mb_strlen($autor) < 2 || mb_strlen($autor) > 80) {
        $bledy[] = 'Podaj imię lub nick (2–80 znaków).';
    }
    if ($ocena < 1 || $ocena > 10) {
        $bledy[] = 'Ocena musi być liczbą od 1 do 10.';
    }
    if (mb_strlen($tresc) < 10 || mb_strlen($tresc) > 2000) {
        $bledy[] = 'Treść recenzji powinna mieć od 10 do 2000 znaków.';
    }
    if (znajdzFilm($filmId) === null) {
        $bledy[] = 'Nie znaleziono filmu.';
    }

    if ($bledy !== []) {
        return ['ok' => false, 'bledy' => $bledy];
    }

    $stmt = db()->prepare(
        'INSERT INTO recenzje (film_id, autor, ocena, tresc) VALUES (:film, :autor, :ocena, :tresc)'
    );
    $stmt->execute([
        'film' => $filmId,
        'autor' => $autor,
        'ocena' => $ocena,
        'tresc' => $tresc,
    ]);

    return ['ok' => true, 'bledy' => []];
}

/** @return list<array<string, mixed>> */
function listaAktorow(): array
{
    $stmt = db()->query(
        'SELECT a.id, a.imie, a.nazwisko, COUNT(o.film_id) AS liczba_filmow
         FROM aktorzy a
         LEFT JOIN obsada o ON o.aktor_id = a.id
         GROUP BY a.id, a.imie, a.nazwisko
         ORDER BY a.nazwisko, a.imie'
    );

    return $stmt->fetchAll();
}

/** @return array<string, mixed>|null */
function znajdzAktora(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM aktorzy WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

/** @return list<array<string, mixed>> */
function filmyAktora(int $aktorId): array
{
    $stmt = db()->prepare(
        'SELECT f.id, f.tytul, f.rok, f.gatunek, o.rola
         FROM obsada o
         JOIN filmy f ON f.id = o.film_id
         WHERE o.aktor_id = :id
         ORDER BY f.rok DESC'
    );
    $stmt->execute(['id' => $aktorId]);

    return $stmt->fetchAll();
}

function zapiszFilm(?int $id, string $tytul, int $rok, string $gatunek, string $opis): int
{
    $tytul = trim($tytul);
    $gatunek = trim($gatunek);
    $opis = trim($opis);

    if ($tytul === '' || $gatunek === '' || $opis === '' || $rok < 1888 || $rok > 2100) {
        throw new InvalidArgumentException('Uzupełnij tytuł, gatunek, opis i poprawny rok.');
    }

    if ($id) {
        $stmt = db()->prepare(
            'UPDATE filmy SET tytul = :tytul, rok = :rok, gatunek = :gatunek, opis = :opis WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'tytul' => $tytul,
            'rok' => $rok,
            'gatunek' => $gatunek,
            'opis' => $opis,
        ]);

        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO filmy (tytul, rok, gatunek, opis) VALUES (:tytul, :rok, :gatunek, :opis)'
    );
    $stmt->execute([
        'tytul' => $tytul,
        'rok' => $rok,
        'gatunek' => $gatunek,
        'opis' => $opis,
    ]);

    return (int) db()->lastInsertId();
}

function zapiszAktora(?int $id, string $imie, string $nazwisko, string $biografia): int
{
    $imie = trim($imie);
    $nazwisko = trim($nazwisko);
    $biografia = trim($biografia);

    if ($imie === '' || $nazwisko === '') {
        throw new InvalidArgumentException('Podaj imię i nazwisko.');
    }

    if ($id) {
        $stmt = db()->prepare(
            'UPDATE aktorzy SET imie = :imie, nazwisko = :nazwisko, biografia = :bio WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'imie' => $imie,
            'nazwisko' => $nazwisko,
            'bio' => $biografia === '' ? null : $biografia,
        ]);

        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO aktorzy (imie, nazwisko, biografia) VALUES (:imie, :nazwisko, :bio)'
    );
    $stmt->execute([
        'imie' => $imie,
        'nazwisko' => $nazwisko,
        'bio' => $biografia === '' ? null : $biografia,
    ]);

    return (int) db()->lastInsertId();
}

/**
 * @param list<array{aktor_id:int, rola:string}> $pozycje
 */
function zapiszObsade(int $filmId, array $pozycje): void
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $del = $pdo->prepare('DELETE FROM obsada WHERE film_id = :id');
        $del->execute(['id' => $filmId]);

        $ins = $pdo->prepare(
            'INSERT INTO obsada (film_id, aktor_id, rola) VALUES (:film, :aktor, :rola)'
        );

        foreach ($pozycje as $pozycja) {
            $aktorId = (int) $pozycja['aktor_id'];
            if ($aktorId <= 0) {
                continue;
            }
            $ins->execute([
                'film' => $filmId,
                'aktor' => $aktorId,
                'rola' => trim($pozycja['rola']),
            ]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function usunFilm(int $id): void
{
    $stmt = db()->prepare('DELETE FROM filmy WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function usunAktora(int $id): void
{
    $stmt = db()->prepare('DELETE FROM aktorzy WHERE id = :id');
    $stmt->execute(['id' => $id]);
}
