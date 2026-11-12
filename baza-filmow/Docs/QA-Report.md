# Raport QA — Baza filmów

**Data raportu:** 2026-11-13 (weryfikacja końcowa; pierwsza wersja 2026-11-02)  
**Status:** ZALICZONE (PASS)  
**Środowisko testowe:** MariaDB 10.4.32 (XAMPP, port 3307) + wbudowany serwer PHP 8.0.30 (port 8000), system Windows

## 1. Zakres testów

Testy objęły wymagania funkcjonalne z `Specs.md`, wymagania niefunkcjonalne (bezpieczeństwo, obsługa błędów) oraz spójność danych. Sprawdzenie wykonano na uruchomionej aplikacji, nie tylko przez analizę kodu.

## 2. Testy funkcjonalne

| Funkcjonalność | Wynik | Dowód |
| --- | --- | --- |
| Lista filmów (`index.php`) | OK | HTTP 200, 6 kart filmów |
| Wyszukiwarka | OK | `?q=Dramat` → 4 filmy, `?q=zzzz` → 0 filmów |
| Strona filmu (`film.php?id=1`) | OK | HTTP 200; opis, obsada, recenzje, średnia |
| Lista aktorów (`aktorzy.php`) | OK | HTTP 200, liczba filmów przy każdym aktorze |
| Profil aktora (`aktor.php?id=5`) | OK | HTTP 200, filmografia z rolami |
| Panel (`admin/index.php`) | OK | HTTP 200, tabele filmów i aktorów |
| Formularz filmu (`admin/film.php`) | OK | HTTP 200; dodanie → 303, liczba filmów 6 → 7; usunięcie → 303, 7 → 6 |
| Formularz aktora (`admin/aktor.php?id=1`) | OK | HTTP 200, edycja i zapis |

## 3. Testy walidacji

Wysłano trzy niepoprawne recenzje. Każda została odrzucona — odpowiedź `200` z komunikatem, liczba recenzji w bazie pozostała bez zmian (8).

| Przypadek | Wynik |
| --- | --- |
| Autor 1 znak (min. 2) | odrzucone |
| Ocena 11 (poza zakresem 1–10) | odrzucone |
| Treść 9 znaków (min. 10) | odrzucone |

Wysłano recenzję poprawną: odpowiedź `303` (PRG), liczba recenzji 8 → 9, rekord obecny w tabeli `recenzje`. Wpis testowy usunięto po zakończeniu testu.

## 4. Testy obsługi błędów

| Przypadek | Wynik |
| --- | --- |
| `film.php?id=999` | HTTP 404 z komunikatem i linkiem powrotu |
| `aktor.php?id=999` | HTTP 404 z komunikatem i linkiem powrotu |

## 5. Testy bezpieczeństwa

- **SQL injection:** wszystkie zapytania w `backend/includes/functions.php` używają `PDO::prepare()` z nazwanymi placeholderami; `PDO::ATTR_EMULATE_PREPARES = false`.
- **XSS:** każde wypisanie danych w widokach przechodzi przez funkcję `e()` (`htmlspecialchars` z `ENT_QUOTES`).
- **Spójność danych:** `zapiszObsade()` działa w transakcji i wycofuje zmiany (`rollBack`) w razie błędu; usuwanie filmu lub aktora kaskadowo czyści powiązania (`ON DELETE CASCADE`).

## 6. Spójność danych po testach

```
filmy: 6 | aktorzy: 12 | obsada: 12 | recenzje: 8
```

Stan zgodny z danymi startowymi w `database/schema.sql`. Uwaga: wcześniej w bazie znajdował się dodatkowy wpis testowy (recenzja „QA Agent" w filmie Incepcja), przez co baza zawierała 9 recenzji, a skrypt tworzył 8. Wpis usunięto — baza i schemat są teraz zgodne.

## 7. Uwagi

- Panel administracyjny nie ma logowania ani tokenów CSRF — zgodnie z decyzją planistyczną (`Specs.md` §8) panel jest lokalny i dydaktyczny. Świadome ograniczenie, nie defekt.
- Sprawdzenie objęło serwer wbudowany PHP. Przy uruchomieniu przez Apache (`htdocs`) konfiguracja adresów jest analogiczna.

## 8. Wnioski

Wszystkie 32 punkty z `Docs/Checklist.md` zostały spełnione. Nie wykryto błędów krytycznych. Aplikacja jest gotowa do przekazania.
