# Architektura

Aplikacja jest klasycznym stosem PHP + MySQL z renderowaniem HTML po stronie serwera.

## Warstwy

```mermaid
flowchart LR
    U[Użytkownik — przeglądarka]
    F[Frontend — HTML / CSS / JS]
    B[Backend — PHP]
    D[(MySQL)]
    U --> F
    F --> B
    B --> D
    D --> B
    B --> F
```

- **Frontend** wyświetla dane i zbiera formularze.
- **Backend PHP** waliduje żądania i wykonuje zapytania.
- **MySQL** przechowuje filmy, aktorów, obsadę i recenzje.

## Przepływ żądania (przykład: dodanie recenzji)

```mermaid
sequenceDiagram
    actor Użytkownik
    participant Przeglądarka
    participant PHP as film.php
    participant FN as functions.php
    participant DB as MySQL

    Użytkownik->>Przeglądarka: Wypełnia formularz
    Przeglądarka->>PHP: POST autor, ocena, treść
    PHP->>PHP: Walidacja pól
    alt Dane niepoprawne
        PHP-->>Przeglądarka: Formularz z komunikatem błędu
    else Dane poprawne
        PHP->>FN: zapiszRecenzje()
        FN->>DB: INSERT prepared statement
        DB-->>FN: OK
        PHP-->>Przeglądarka: Redirect 303 (PRG)
        Przeglądarka->>PHP: GET film.php?id=…
        PHP->>DB: SELECT film, obsada, recenzje
        PHP-->>Przeglądarka: HTML ze świeżą recenzją
    end
```

## Katalogi

| Katalog / plik | Odpowiedzialność |
| --- | --- |
| `frontend/css`, `frontend/js` | Wygląd i drobne zachowania UI |
| `backend/config` | Połączenie PDO z MySQL |
| `backend/includes` | Nagłówek, stopka, funkcje domenowe |
| `database/schema.sql` | DDL + dane startowe |
| `admin/` | CRUD filmów i aktorów |
| `Docs/` | Specyfikacja, architektura, workflow, lista kontrolna, sesje agentów, raport QA, sprawozdanie |

## Bezpieczeństwo (poziom dydaktyczny)

- PDO + placeholdery (ochrona przed SQL injection).
- `htmlspecialchars` przy wypisywaniu pól.
- Panel admina **nie** jest chroniony hasłem — tylko do lokalnego projektu szkolnego.
