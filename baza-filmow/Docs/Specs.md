# Specyfikacja — Baza filmów

**Projekt:** `baza-filmow`  
**Język interfejsu i dokumentacji:** polski  
**Technologie:** PHP 8, MySQL/MariaDB, HTML, CSS, JavaScript  
**Uczeń (kierownik projektu):** ryxen  
**Data planowania:** 29 października 2026

## 1. Cel

Prosta aplikacja internetowa do przeglądania katalogu filmów, obsady i recenzji. Użytkownik może wyszukiwać filmy, otwierać szczegóły, czytać recenzje i dodawać własne oceny (1–10). Dodatkowo dostępny jest prosty panel administracyjny do dodawania i edycji filmów oraz aktorów — **bez systemu kont**.

## 2. Decyzje z etapu planowania

| Temat | Decyzja |
| --- | --- |
| Nazwa katalogu | `baza-filmow` |
| Konta użytkowników | brak |
| Panel administracyjny | tak, bez logowania (środowisko lokalne / zadanie szkolne) |
| Skala ocen | liczby całkowite 1–10 |
| Relacja film–aktor | wiele-do-wielu przez tabelę `obsada` (z polem `rola`) |
| Język UI | polski |
| Środowisko uruchomienia | XAMPP: MariaDB 10.4 + wbudowany serwer PHP (port bazy 3307, serwer PHP 8000) lub Apache z `htdocs` |

## 3. Wymagania funkcjonalne

### 3.1 Katalog filmów

- Lista filmów: tytuł, rok, gatunek, krótki opis.
- Wyszukiwanie po tytule, gatunku lub opisie.
- Strona szczegółów filmu: pełny opis, obsada, recenzje, średnia ocena.

### 3.2 Baza aktorów

- Lista aktorów (imię i nazwisko).
- Strona aktora: filmografia (filmy + role).
- Jeden aktor może występować w wielu filmach.

### 3.3 Recenzje

- Wyświetlanie recenzji przypisanych do filmu (autor, ocena, treść, data).
- Formularz: autor, ocena 1–10, treść.
- Walidacja po stronie serwera (i podstawowa w przeglądarce).
- Zapis w MySQL i ponowne wyświetlenie na stronie filmu.

### 3.4 Panel administracyjny (zakres dodatkowy)

- Dodawanie i edycja filmów.
- Dodawanie i edycja aktorów.
- Przypisywanie obsady (aktor + rola) do filmu.
- Brak autoryzacji — panel jest częścią lokalnej aplikacji dydaktycznej.

## 4. Wymagania niefunkcjonalne

- Zapytania SQL przez PDO i prepared statements.
- Escapowanie danych wyjściowych (ochrona przed XSS).
- Czytelny, spójny interfejs (motyw kinowy).
- Działanie lokalne na Windows z XAMPP.

## 5. Model danych

Tabele: `filmy`, `aktorzy`, `obsada`, `recenzje`.

```mermaid
erDiagram
    FILMY {
        int id PK
        varchar tytul
        int rok
        varchar gatunek
        text opis
    }
    AKTORZY {
        int id PK
        varchar imie
        varchar nazwisko
        text biografia
    }
    OBSADA {
        int film_id PK, FK
        int aktor_id PK, FK
        varchar rola
    }
    RECENZJE {
        int id PK
        int film_id FK
        varchar autor
        int ocena
        text tresc
        datetime utworzono
    }
    FILMY ||--o{ OBSADA : zawiera
    AKTORZY ||--o{ OBSADA : wystepuje
    FILMY ||--o{ RECENZJE : posiada
```

## 6. Strony aplikacji

| Ścieżka | Opis |
| --- | --- |
| `index.php` | Katalog filmów + wyszukiwarka |
| `film.php?id=` | Szczegóły, obsada, recenzje, formularz |
| `aktorzy.php` | Lista aktorów |
| `aktor.php?id=` | Profil aktora i filmografia |
| `admin/index.php` | Panel: listy i skróty |
| `admin/film.php` | Formularz filmu + obsada |
| `admin/aktor.php` | Formularz aktora |

## 7. Walidacja recenzji

- `autor`: wymagany, 2–80 znaków.
- `ocena`: liczba całkowita od 1 do 10.
- `tresc`: wymagana, 10–2000 znaków.
- `film_id`: musi istnieć w tabeli `filmy`.
- Po sukcesie: przekierowanie PRG na `film.php?id=…&ok=1`.

## 8. Poza zakresem

- Rejestracja / logowanie.
- Uploady plakatów.
- Paginacja (katalog jest niewielki — dane przykładowe).
- API REST.

## 9. Kryteria akceptacji

Pełna lista kontrolna (32 punkty ze sposobem sprawdzenia) znajduje się w `Docs/Checklist.md`. Obejmuje: uruchomienie z bazą, listę i szczegóły filmów, obsadę, recenzje, panel administracyjny, dokumentację agentów, testy QA i sprawozdanie końcowe.

Status: wszystkie punkty spełnione (weryfikacja 2026-11-13).
