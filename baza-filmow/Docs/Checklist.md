# Lista kontrolna kryteriów akceptacji — Baza filmów

Dokument uzupełnia `Docs/Specs.md` (sekcja „Kryteria akceptacji"). Zawiera pełną listę kontrolną zadania wraz ze sposobem sprawdzenia każdego punktu.

**Data weryfikacji:** 2026-11-13  
**Metoda:** uruchomienie aplikacji lokalnie (MariaDB 10.4 na porcie 3307 + wbudowany serwer PHP na porcie 8000) i testy żądań HTTP oraz stanu bazy.

## 1. Wymagania funkcjonalne

| # | Kryterium | Status | Jak sprawdzono |
| --- | --- | --- | --- |
| 1 | Katalog filmów: lista z tytułem, rokiem, gatunkiem i opisem | SPEŁNIONE | `index.php` — karty z czterema polami |
| 2 | Wyszukiwanie filmów | SPEŁNIONE | `index.php?q=Dramat` zwraca `200` i zawężoną listę |
| 3 | Strona szczegółów filmu | SPEŁNIONE | `film.php?id=1` zwraca `200` (opis, obsada, recenzje, średnia) |
| 4 | Baza aktorów: informacje o aktorach | SPEŁNIONE | `aktorzy.php`, `aktor.php?id=5` — imię, nazwisko, biografia |
| 5 | Powiązanie aktor–film (wiele-do-wielu) z rolą | SPEŁNIONE | tabela `obsada`, klucz złożony `film_id + aktor_id`, pole `rola` |
| 6 | Wyświetlanie recenzji przypisanych do filmu | SPEŁNIONE | `recenzjeFilmu()` + sekcja „Recenzje" w `film.php` |
| 7 | Dodawanie opinii i oceny w skali 1–10 | SPEŁNIONE | `dodajRecenzje()`; POST zwraca `303` i zapisuje wiersz |
| 8 | Walidacja danych wejściowych | SPEŁNIONE | autor 2–80 znaków, ocena 1–10, treść 10–2000 znaków (PHP + JS) |
| 9 | Dane pobierane i zapisywane przez backend PHP | SPEŁNIONE | wszystkie zapytania w `backend/includes/functions.php` |
| 10 | Panel: dodawanie i edycja filmów | SPEŁNIONE | `admin/film.php` (+ przypisywanie obsady) |
| 11 | Panel: dodawanie i edycja aktorów | SPEŁNIONE | `admin/aktor.php` |
| 12 | Usuwanie filmów i aktorów | SPEŁNIONE | `admin/index.php`, `usunFilm()`, `usunAktor()` |

## 2. Baza danych

| # | Kryterium | Status | Jak sprawdzono |
| --- | --- | --- | --- |
| 13 | Cztery tabele: `filmy`, `aktorzy`, `obsada`, `recenzje` | SPEŁNIONE | `database/schema.sql`, zgodne z ERD w `Specs.md` |
| 14 | Klucze obce między tabelami | SPEŁNIONE | `fk_obsada_film`, `fk_obsada_aktor`, `fk_recenzje_film` |
| 15 | Spójność przy usuwaniu (`ON DELETE CASCADE`) | SPEŁNIONE | usunięcie filmu/aktora czyści powiązania i recenzje |
| 16 | Dane startowe do prezentacji | SPEŁNIONE | 6 filmów, 12 aktorów, 12 ról, 8 recenzji |

## 3. Architektura i struktura projektu

| # | Kryterium | Status | Jak sprawdzono |
| --- | --- | --- | --- |
| 17 | Podział na warstwy frontend / backend / baza | SPEŁNIONE | `frontend/`, `backend/`, `database/` |
| 18 | Struktura katalogów zgodna z zadaniem | SPEŁNIONE | drzewo w `Final-Report.md` §4 |
| 19 | Katalog `Docs/` z dokumentacją | SPEŁNIONE | 6 dokumentów + `Sessions/` |
| 20 | Sesja dla każdego agenta | SPEŁNIONE | Planning, DataAnalyst, Backend, Frontend, QA |

## 4. Dokumentacja

| # | Kryterium | Status | Plik |
| --- | --- | --- | --- |
| 21 | Specyfikacja | SPEŁNIONE | `Docs/Specs.md` |
| 22 | Architektura | SPEŁNIONE | `Docs/Architecture.md` |
| 23 | Workflow (proces i role agentów) | SPEŁNIONE | `Docs/Workflow.md` |
| 24 | Raport QA | SPEŁNIONE | `Docs/QA-Report.md` |
| 25 | Sprawozdanie końcowe | SPEŁNIONE | `Docs/Final-Report.md` |
| 26 | Lista kontrolna kryteriów | SPEŁNIONE | `Docs/Checklist.md` (ten plik) |
| 27 | Instrukcja uruchomienia | SPEŁNIONE | `README.md` |

## 5. Jakość i bezpieczeństwo

| # | Kryterium | Status | Jak sprawdzono |
| --- | --- | --- | --- |
| 28 | Ochrona przed SQL injection | SPEŁNIONE | PDO + `prepare()` z placeholderami w każdym zapytaniu |
| 29 | Ochrona przed XSS | SPEŁNIONE | funkcja `e()` (`htmlspecialchars`) przy każdym wypisaniu danych |
| 30 | Obsługa nieistniejących zasobów | SPEŁNIONE | `film.php?id=999` i `aktor.php?id=999` zwracają `404` |
| 31 | Wzorzec Post-Redirect-Get po zapisie | SPEŁNIONE | przekierowanie `303` po dodaniu recenzji, filmu i aktora |
| 32 | Transakcyjny zapis obsady | SPEŁNIONE | `zapiszObsade()` w transakcji z `rollBack()` przy błędzie |

## 6. Świadomie poza zakresem (zgodnie ze specyfikacją)

Punkty wykluczone decyzją z etapu planowania (`Specs.md` §8) — nie stanowią braku:

- rejestracja i logowanie użytkowników,
- autoryzacja dostępu do panelu administracyjnego (panel lokalny, dydaktyczny),
- upload plakatów (katalog opisowy, bez obrazów),
- paginacja katalogu (niewielki zestaw danych),
- API REST.

## 7. Wnioski

Wszystkie 32 punkty kontrolne zostały spełnione. Aplikacja uruchamia się lokalnie, wszystkie strony odpowiadają poprawnie, a zapis i odczyt danych z bazy działa zgodnie z założeniami. Zgodność potwierdzono także w `Docs/QA-Report.md`.
