# Sesja — QA Agent

**Data:** 2026-11-13 (pierwsza wersja 2026-11-02)  
**Wejście:** gotowa aplikacja (Backend, Frontend, Data Analyst) uruchomiona lokalnie  
**Środowisko:** MariaDB 10.4.32 (port 3307) + wbudowany serwer PHP 8.0.30 (port 8000)

## Wykonane

- Weryfikacja struktury katalogów — zgodna ze specyfikacją zadania.
- Weryfikacja modelu danych — tabele i relacje w `schema.sql` pokrywają się z diagramem ERD w `Specs.md`.
- Testy funkcjonalne na uruchomionej aplikacji:
    - wszystkie 8 adresów aplikacji zwraca `200`,
    - wyszukiwarka: `?q=Dramat` zawęża listę z 6 do 4 filmów, `?q=zzzz` zwraca pusty wynik,
    - dodanie filmu w panelu: odpowiedź `303`, liczba filmów 6 → 7; usunięcie: `303`, 7 → 6,
    - dodanie recenzji: `303` i rekord w bazie.
- Testy walidacji: odrzucono recenzję z autorem 1-znakowym, oceną 11 i treścią 9-znakową — liczba recenzji w bazie bez zmian.
- Testy obsługi błędów: `film.php?id=999` i `aktor.php?id=999` zwracają `404`.
- Testy bezpieczeństwa: PDO z prepared statements (SQL injection), funkcja `e()` z `htmlspecialchars` (XSS), transakcja z wycofaniem przy zapisie obsady.
- Kontrola spójności danych: po testach baza zawiera 6 filmów, 12 aktorów, 12 ról i 8 recenzji — zgodnie z danymi startowymi.

## Poprawki zgłoszone przy weryfikacji

- Z bazy usunięto pozostawiony wpis testowy (recenzja „QA Agent" w filmie Incepcja, dodana 2026-10-29). Powodował rozbieżność: 9 recenzji w bazie wobec 8 tworzonych przez `schema.sql`.
- Zweryfikowano silnik: jest to MariaDB 10.4.32, a nie MySQL 8 — zaktualizowano opisy w dokumentacji.

## Pliki

- `Docs/QA-Report.md`
- `Docs/Checklist.md` (lista kontrolna kryteriów akceptacji)

## Uwagi

- Panel administracyjny nie ma logowania ani tokenów CSRF — świadoma decyzja z etapu planowania, nie defekt.
- Serwery (baza i PHP) muszą działać w osobnych oknach terminala; uruchomienie innego polecenia w tym samym oknie kończy serwer.
