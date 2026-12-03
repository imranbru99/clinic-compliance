# Yarrowyard

Clinic Compliance at Yarrowyard is how a Istanbul clinic opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Yarrowyard](docs/screenshots/dashboard.svg)

Clinic Compliance is the healthcare desk Yarrowyard runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowyard
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0300`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowyard and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 400 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowyard uses Clinic Compliance to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0300`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowyard only.

## Books

### Clinic Compliance

Table `b0300_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Next due** (`next_due`, date)
- **Findings** (`finding_count`, int)
- **Clinician** (`clinician_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Clinic Compliance record 1 · Omar Saleh Yarrowyard · Yarrowyard · 940.00
- Clinic Compliance record 2 · Layla Mansour Yarrowyard · Yarrowyard · 964.00
- Clinic Compliance record 3 · Hassan Saleh Yarrowyard · Yarrowyard · 988.00
- Clinic Compliance record 4 · Yara Mansour Yarrowyard · Yarrowyard · 1012.00

### Accounts · Clinic Compliance

Table `b0300_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Account note** (`account_note`, text)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Clinic Compliance party 1 · Karim Saleh Yarrowyard · Yarrowyard · 951.00
- Clinic Compliance party 2 · Hiba Mansour Yarrowyard · Yarrowyard · 975.00
- Clinic Compliance party 3 · Samir Saleh Yarrowyard · Yarrowyard · 999.00
- Clinic Compliance party 4 · Dina Mansour Yarrowyard · Yarrowyard · 1023.00

### Money · Yarrowyard

Table `b0300_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Clinic Compliance cash 1 · Rashid Saleh Yarrowyard · Yarrowyard · 962.00
- Clinic Compliance cash 2 · Salma Mansour Yarrowyard · Yarrowyard · 986.00
- Clinic Compliance cash 3 · Farid Saleh Yarrowyard · Yarrowyard · 1010.00
- Clinic Compliance cash 4 · Amira Mansour Yarrowyard · Yarrowyard · 1034.00

### Crew · Istanbul

Table `b0300_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Clinic Compliance crew 1 · Omar Saleh Yarrowyard · Yarrowyard · 973.00
- Clinic Compliance crew 2 · Layla Mansour Yarrowyard · Yarrowyard · 997.00
- Clinic Compliance crew 3 · Hassan Saleh Yarrowyard · Yarrowyard · 1021.00
- Clinic Compliance crew 4 · Yara Mansour Yarrowyard · Yarrowyard · 1045.00

### Suppliers · Clinic Compliance

Table `b0300_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Clinic Compliance supply 1 · Karim Saleh Yarrowyard · Yarrowyard · 984.00
- Clinic Compliance supply 2 · Hiba Mansour Yarrowyard · Yarrowyard · 1008.00
- Clinic Compliance supply 3 · Samir Saleh Yarrowyard · Yarrowyard · 1032.00
- Clinic Compliance supply 4 · Dina Mansour Yarrowyard · Yarrowyard · 1056.00

### Diary · Yarrowyard

Table `b0300_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Clinic Compliance diary 1 · Rashid Saleh Yarrowyard · Yarrowyard · 995.00
- Clinic Compliance diary 2 · Salma Mansour Yarrowyard · Yarrowyard · 1019.00
- Clinic Compliance diary 3 · Farid Saleh Yarrowyard · Yarrowyard · 1043.00
- Clinic Compliance diary 4 · Amira Mansour Yarrowyard · Yarrowyard · 1067.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowyard Owner | admin@example.com | password | Every book, settings, and users |
| Omar Saleh Yarrowyard | manager@clinic-compliance.test | password | Money, crew, and suppliers |
| Layla Mansour Yarrowyard | staff@clinic-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Compliance**. The first sample already there is “Clinic Compliance record 1 · Omar Saleh Yarrowyard · Yarrowyard”.
3. The lead checks **Money · Yarrowyard** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Clinic Compliance**.
5. The day closes with a line on **Diary · Yarrowyard**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowyard uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowyard**, or turn a healthcare note into a customer message in the language of Turkey.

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

Yarrowyard uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `YARR-0300`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowyard in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

