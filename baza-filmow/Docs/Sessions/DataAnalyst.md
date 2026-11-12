# Sesja — Data Analyst

**Data:** 2026-10-29  
**Wejście:** `Docs/Specs.md`

## Wykonane

- Zaprojektowano 4 tabele InnoDB, utf8mb4: `filmy`, `aktorzy`, `obsada`, `recenzje`.
- Relacja M:N film–aktor przez `obsada` (klucz złożony `film_id + aktor_id`, pole `rola`).
- Recenzje: FK do filmu, ocena 1–10 (`CHECK`), znacznik czasu `utworzono`.
- `ON DELETE CASCADE` — usunięcie filmu lub aktora czyści powiązania.
- Dane startowe: 6 filmów, 12 aktorów, 12 ról, 8 recenzji (polskie i międzynarodowe tytuły).

## Pliki

- `database/schema.sql`

## Uwagi

- Silnik na tej maszynie to **MariaDB 10.4.32** (XAMPP). Constraint `CHECK (ocena BETWEEN 1 AND 10)` działa od MariaDB 10.2 oraz MySQL 8.0.16 — został przetestowany i jest aktywny. Przy starszym silniku można usunąć linię `CONSTRAINT chk_ocena`.
- Indeksy na tytule, gatunku i nazwisku pod wyszukiwanie i listy.
