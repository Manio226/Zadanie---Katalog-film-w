# Baza filmów

Prosta aplikacja internetowa (PHP + MySQL) do przeglądania filmów, aktorów i recenzji. Projekt dydaktyczny realizowany przez zespół agentów AI pod kierunkiem ucznia.

## Wymagania

- XAMPP (PHP z `pdo_mysql` + MariaDB/MySQL)
- Przeglądarka

Na tej maszynie PHP CLI z XAMPP: `C:\xampp\php\php.exe`, serwer bazy: `C:\xampp\mysql` (MariaDB 10.4.32).

## Uruchomienie lokalne

W tym katalogu znajduje się już gotowa baza danych (`baza_filmow`) wraz z danymi, w podkatalogu `.mysql-data`. Nie trzeba nic importować — wystarczy uruchomić bazę i serwer PHP.

1. Uruchom bazę projektu (osobne okno terminala):

```bat
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\Users\manie\baza-filmow\.mysql-data\my.ini --console
```

Baza nasłuchuje wtedy na porcie **3307** (konfiguracja w `.mysql-data\my.ini`).

2. W drugim oknie uruchom serwer PHP:

```bat
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t C:\Users\manie\baza-filmow
```

3. Otwórz [http://127.0.0.1:8000](http://127.0.0.1:8000).

Zatrzymanie: `Ctrl + C` w oknie danego procesu.

> **Ważne:** każde z tych poleceń uruchamia proces działający w tle. Uruchomienie kolejnego polecenia w tym samym oknie terminala kończy serwer. Trzymaj bazę i serwer PHP w dwóch oddzielnych oknach.
>
> Nie usuwaj katalogu `.mysql-data` — znajdują się w nim wszystkie dane aplikacji.

### Uruchomienie od zera (import schematu)

Jeśli chcesz odtworzyć bazę na innym komputerze lub na czystym XAMPP, zaimportuj schemat do swojego serwera bazy (domyślny port XAMPP to 3306, bazę projektu uruchamiasz na 3307):

```bat
C:\xampp\mysql\bin\mysql.exe -u root -P 3306 < database\schema.sql
```

Jeśli root ma hasło, dodaj `-p`. Skrypt tworzy bazę `baza_filmow`, cztery tabele oraz dane startowe: 6 filmów, 12 aktorów, 12 ról i 8 recenzji.

Alternatywnie skopiuj katalog do `C:\xampp\htdocs\baza-filmow` i korzystaj z Apache.

## Konfiguracja bazy

Domyślnie: host `127.0.0.1`, baza `baza_filmow`, użytkownik `root`, puste hasło (standard XAMPP).

Aplikacja próbuje połączyć się kolejno na portach `3306`, a następnie `3307` — dzięki temu działa zarówno z bazą projektu, jak i z serwerem XAMPP. Port można wymusić zmienną `DB_PORT`.

Zmienne środowiskowe: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Wersjonowanie

Projekt nie jest objęty repozytorium git — git nie jest zainstalowany na tej maszynie (nie ma go w `PATH` ani w typowych lokalizacjach). Plik `.gitignore` został przygotowany na przyszłość: można zainicjować repozytorium po instalacji gita, a plik od razu wyklucza katalog danych `.mysql-data/` i plik konfiguracji lokalnej.

## Funkcje

- Katalog filmów i wyszukiwanie
- Szczegóły filmu, obsada, recenzje (ocena 1–10)
- Lista i profile aktorów
- Panel `/admin` do dodawania i edycji (bez logowania)

## Dokumentacja

Zobacz katalog `Docs/`:

- `Specs.md` — specyfikacja i decyzje projektowe
- `Architecture.md` — warstwy i przepływ żądania
- `Workflow.md` — proces realizacji i role agentów
- `Checklist.md` — lista kontrolna kryteriów akceptacji
- `QA-Report.md` — wyniki testów
- `Final-Report.md` — sprawozdanie końcowe
- `Sessions/` — zapisy sesji poszczególnych agentów
