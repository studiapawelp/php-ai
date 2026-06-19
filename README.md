# AI Mail Assistant

Aplikacja webowa, która pomaga pisać lepsze e-maile przy użyciu AI. Opisujesz, do kogo
i co chcesz przekazać, wybierasz ton oraz długość, a aplikacja generuje gotowy temat i treść
wiadomości. Całość zbudowana w **Laravel 13** i uruchamiana **wyłącznie przez Docker**.

## Funkcje

- Rejestracja, logowanie, wylogowanie i reset hasła (Laravel Breeze, Blade + Tailwind).
- Marketingowa strona startowa (landing) dla niezalogowanych.
- Formularz asystenta: odbiorca, treść/brief, ton, długość, język wyniku.
- Generowanie tematu i treści e-maila przez AI, z przyciskiem „Kopiuj do schowka" i ponownym generowaniem.
- Dwie implementacje dostawcy AI: **OpenRouter** (API zgodne z OpenAI) oraz **Anthropic**.
- Historia generacji z paginacją i podglądem szczegółów (dostępna tylko dla właściciela).
- Testy feature (PHPUnit) uruchamiane w kontenerze.

## Stack

- PHP 8.3 (PHP-FPM) + Laravel 13
- MySQL 8
- Nginx (port `8080`)
- Node 20 + Vite + Tailwind CSS (kontener `node`)

## Wymagania

Tylko **Docker** i **Docker Compose**. Nie musisz instalować lokalnie PHP, Composera, Node ani npm —
wszystkie polecenia uruchamiane są w kontenerach.

## Szybki start

```bash
# 1. Uruchom całą aplikację (zbuduje obrazy przy pierwszym uruchomieniu)
docker compose up -d --build
```

Przy pierwszym starcie kontener `app` automatycznie:

1. zainstaluje zależności Composera (`composer install`),
2. utworzy plik `.env` na podstawie `.env.example` (jeśli nie istnieje),
3. wygeneruje `APP_KEY`,
4. wykona migracje bazy danych.

Kontener `node` w tym czasie zainstaluje zależności npm i zbuduje pliki front-endu (a następnie
przebudowuje je przy zmianach). Pierwsze uruchomienie może potrwać 1–2 minuty.

Gdy kontenery wstaną, otwórz: **http://localhost:8080**

Status kontenerów sprawdzisz poleceniem:

```bash
docker compose ps
```

## Konfiguracja klucza AI

Generowanie e-maili wymaga klucza API jednego z dostawców. Edytuj plik `.env`:

### Wariant A — OpenRouter (domyślny)

```dotenv
AI_PROVIDER=openrouter
AI_MODEL=openai/gpt-4o-mini
OPENROUTER_API_KEY=sk-or-...   # klucz z https://openrouter.ai/keys
```

### Wariant B — Anthropic

```dotenv
AI_PROVIDER=anthropic
AI_MODEL=claude-sonnet-4-5
ANTHROPIC_API_KEY=sk-ant-...   # klucz z https://console.anthropic.com/
```

Po zmianie `.env` zmiany działają od razu. W razie potrzeby zrestartuj kontener aplikacji:

```bash
docker compose restart app
```

> Jeśli klucz nie jest ustawiony lub dostawca zwróci błąd (np. limit zapytań, nieprawidłowy model),
> aplikacja pokaże czytelny komunikat zamiast się wywrócić.

## Przydatne polecenia

```bash
# Migracje (uruchamiane też automatycznie przy starcie)
docker compose exec app php artisan migrate

# Testy feature/unit
docker compose exec app php artisan test

# Sprawdzenie stylu kodu (PSR-12, Laravel Pint)
docker compose exec app ./vendor/bin/pint --test

# Jednorazowe zbudowanie assetów front-endu
docker compose exec node npm run build

# Zatrzymanie aplikacji
docker compose down
```

## Jak przetestować generowanie e-maila

1. Wejdź na http://localhost:8080 i kliknij **Zarejestruj się**, załóż konto.
2. Po zalogowaniu trafisz do panelu **Asystent**.
3. Wypełnij pola: **Do kogo**, **Treść / co chcę przekazać**, wybierz **Ton**, **Długość** i **Język wyniku**.
4. Kliknij **Wygeneruj e-mail** — po chwili zobaczysz wygenerowany temat i treść.
5. Skorzystaj z **Kopiuj** / **Kopiuj całość** lub **Generuj ponownie**.
6. Zakładka **Historia** zawiera wszystkie Twoje wygenerowane e-maile wraz z podglądem szczegółów.

## Porty

| Usługa | Port hosta |
| ------ | ---------- |
| Aplikacja (nginx) | `8080` |
| MySQL | `3307` |

## Struktura (skrót)

```
app/
  Contracts/AiMailWriterInterface.php   # interfejs warstwy AI
  Enums/                                # EmailTone, EmailLength, EmailLanguage
  Exceptions/                           # własne wyjątki AI (brak klucza, limit, błąd)
  Http/Controllers/                     # EmailGenerator, EmailHistory, Auth, Profile
  Http/Requests/                        # walidacja (Form Requests)
  Models/                               # User, EmailGeneration
  Providers/AiServiceProvider.php       # bindowanie implementacji wg AI_PROVIDER
  Services/Ai/                          # OpenRouter, Anthropic + DTO
config/ai.php                           # konfiguracja dostawcy AI
docker/                                 # Dockerfile (php-fpm), nginx
docker-compose.yml
resources/views/                        # landing, generator, history, auth (Blade)
tests/Feature/                          # testy feature
```


