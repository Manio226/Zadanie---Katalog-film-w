# Workflow projektu i użytkownika

## Proces realizacji (zespół agentów)

```mermaid
flowchart TD
    A[Rozpoczęcie projektu] --> B[Planning Agent — rozmowa z uczniem]
    B --> C[Specs.md + diagramy Mermaid]
    C --> D{Zatwierdzenie planu}
    D -->|OK| E[Frontend Agent]
    D -->|OK| F[Backend Agent]
    D -->|OK| G[Data Analyst]
    E --> H[Integracja aplikacji]
    F --> H
    G --> H
    H --> I[QA — testy]
    I -->|Błędy| J[Poprawki u właściwego agenta]
    J --> I
    I -->|Zaliczone| K[Dokumentacja Sessions]
    K --> L[Sprawozdanie końcowe]
    L --> M[Gotowy projekt]
```

## Workflow użytkownika: film i recenzja

```mermaid
flowchart TD
    A[Otwarcie aplikacji] --> B[Lista filmów]
    B --> C[Wybór filmu]
    C --> D[Szczegóły: opis, obsada, recenzje]
    D --> E{Co chce zrobić użytkownik?}
    E -->|Czytanie| F[Przeczytać recenzje]
    E -->|Dodawanie| G[Formularz oceny i opinii]
    G --> H{Walidacja danych}
    H -->|Niepoprawne| G
    H -->|Poprawne| I[Zapis recenzji w MySQL]
    I --> J[Wyświetlenie nowej recenzji]
```

## Role agentów

| Agent | Wejście | Wyjście |
| --- | --- | --- |
| Planning | Wymagania ucznia | `Specs.md`, `Architecture.md`, `Workflow.md`, `Sessions/Planning.md` |
| Data Analyst | Specyfikacja tabel | `database/schema.sql`, `Sessions/DataAnalyst.md` |
| Backend | Specs + schemat | PHP, `Sessions/Backend.md` |
| Frontend | Specs + strony PHP | CSS/JS, `Sessions/Frontend.md` |
| QA | Działająca aplikacja | `QA-Report.md`, `Checklist.md`, `Sessions/QA.md` |
