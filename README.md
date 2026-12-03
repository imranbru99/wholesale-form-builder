# Atlasdock

Open Atlasdock when the warehouse in Warsaw needs Wholesale Form Builder handled beside payroll, vendors, and the week's cash.

![Dashboard of Atlasdock](docs/screenshots/dashboard.svg)

Wholesale Form Builder is the wholesale desk Atlasdock runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlasdock
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0805`
- Three roles: owner, lead, and floor
- Sample rows that name Atlasdock and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 905 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlasdock uses Wholesale Form Builder to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0805`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlasdock only.

## Books

### Wholesale Form Builder

Table `b0805_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Wholesale Form Builder record 1 · Elena Silva Atlasdock · Atlasdock · 935.00
- Wholesale Form Builder record 2 · Jonas Horvat Atlasdock · Atlasdock · 959.00
- Wholesale Form Builder record 3 · Ines Silva Atlasdock · Atlasdock · 983.00
- Wholesale Form Builder record 4 · Hugo Horvat Atlasdock · Atlasdock · 1007.00

### Accounts · Wholesale Form Builder

Table `b0805_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Wholesale Form Builder party 1 · Greta Silva Atlasdock · Atlasdock · 946.00
- Wholesale Form Builder party 2 · Luca Horvat Atlasdock · Atlasdock · 970.00
- Wholesale Form Builder party 3 · Freya Silva Atlasdock · Atlasdock · 994.00
- Wholesale Form Builder party 4 · Mateo Horvat Atlasdock · Atlasdock · 1018.00

### Money · Atlasdock

Table `b0805_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Wholesale Form Builder cash 1 · Clara Silva Atlasdock · Atlasdock · 957.00
- Wholesale Form Builder cash 2 · Soren Horvat Atlasdock · Atlasdock · 981.00
- Wholesale Form Builder cash 3 · Petra Silva Atlasdock · Atlasdock · 1005.00
- Wholesale Form Builder cash 4 · Nolan Horvat Atlasdock · Atlasdock · 1029.00

### Crew · Warsaw

Table `b0805_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale Form Builder crew 1 · Elena Silva Atlasdock · Atlasdock · 968.00
- Wholesale Form Builder crew 2 · Jonas Horvat Atlasdock · Atlasdock · 992.00
- Wholesale Form Builder crew 3 · Ines Silva Atlasdock · Atlasdock · 1016.00
- Wholesale Form Builder crew 4 · Hugo Horvat Atlasdock · Atlasdock · 1040.00

### Suppliers · Wholesale Form Builder

Table `b0805_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Wholesale Form Builder supply 1 · Greta Silva Atlasdock · Atlasdock · 979.00
- Wholesale Form Builder supply 2 · Luca Horvat Atlasdock · Atlasdock · 1003.00
- Wholesale Form Builder supply 3 · Freya Silva Atlasdock · Atlasdock · 1027.00
- Wholesale Form Builder supply 4 · Mateo Horvat Atlasdock · Atlasdock · 1051.00

### Diary · Atlasdock

Table `b0805_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Wholesale Form Builder diary 1 · Clara Silva Atlasdock · Atlasdock · 990.00
- Wholesale Form Builder diary 2 · Soren Horvat Atlasdock · Atlasdock · 1014.00
- Wholesale Form Builder diary 3 · Petra Silva Atlasdock · Atlasdock · 1038.00
- Wholesale Form Builder diary 4 · Nolan Horvat Atlasdock · Atlasdock · 1062.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlasdock Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Atlasdock | manager@wholesale-form-builder.test | password | Money, crew, and suppliers |
| Jonas Horvat Atlasdock | staff@wholesale-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Form Builder**. The first sample already there is “Wholesale Form Builder record 1 · Elena Silva Atlasdock · Atlasdock”.
3. The lead checks **Money · Atlasdock** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Wholesale Form Builder**.
5. The day closes with a line on **Diary · Atlasdock**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlasdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlasdock uses it for the desk assistant: draft a reply, summarize **Diary · Atlasdock**, or turn a wholesale note into a customer message in the language of Poland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Atlasdock uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `ATLA-0805`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlasdock in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

