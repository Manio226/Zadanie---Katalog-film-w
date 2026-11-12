# Sesja — Backend Agent

**Data:** 2026-10-29  
**Wejście:** Specs + `database/schema.sql`

## Wykonane

- Połączenie PDO w `backend/config/db.php` (zmienne środowiskowe, wyjątki, `utf8mb4`).
- Warstwa funkcji: listy, szczegóły, recenzje, CRUD admina, zapis obsady w transakcji.
- Strony: `index.php`, `film.php`, `aktorzy.php`, `aktor.php`.
- Panel: `admin/index.php`, `admin/film.php`, `admin/aktor.php`.
- Walidacja recenzji po stronie serwera, wzorzec PRG po zapisie.
- Prepared statements i `htmlspecialchars` (`e()`).

## Pliki

- `backend/config/db.php`
- `backend/includes/functions.php`
- `backend/includes/header.php`, `footer.php`
- `index.php`, `film.php`, `aktor.php`, `aktorzy.php`
- `admin/*.php`

## Problemy

- PHP w `C:\php` nie ma `pdo_mysql` ani `php.ini`. Do uruchomienia używamy `C:\xampp\php\php.exe`.
- Brak Docker — środowisko oparte na XAMPP.
