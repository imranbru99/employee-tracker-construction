# Marrowforge

Marrowforge's Employee Tracker Construction is the construction record: a customer, a job, a price, and the person who did the work.

![Dashboard of Marrowforge](docs/screenshots/dashboard.svg)

Employee Tracker Construction is the construction desk Marrowforge runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowforge
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0239`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowforge and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 339 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowforge uses Employee Tracker Construction to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0239`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowforge only.

## Books

### Employee Tracker Construction

Table `b0239_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Employee Tracker Construction record 1 · Mateo Oliveira Marrowforge · Marrowforge · 4581.00
- Employee Tracker Construction record 2 · Sofia Santos Marrowforge · Marrowforge · 4605.00
- Employee Tracker Construction record 3 · Camila Oliveira Marrowforge · Marrowforge · 4629.00
- Employee Tracker Construction record 4 · Andre Santos Marrowforge · Marrowforge · 4653.00

### Accounts · Employee Tracker Construction

Table `b0239_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Employee Tracker Construction party 1 · Lucia Oliveira Marrowforge · Marrowforge · 4592.00
- Employee Tracker Construction party 2 · Diego Santos Marrowforge · Marrowforge · 4616.00
- Employee Tracker Construction party 3 · Valentina Oliveira Marrowforge · Marrowforge · 4640.00
- Employee Tracker Construction party 4 · Noah Santos Marrowforge · Marrowforge · 4664.00

### Money · Marrowforge

Table `b0239_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Employee Tracker Construction cash 1 · Isabella Oliveira Marrowforge · Marrowforge · 4603.00
- Employee Tracker Construction cash 2 · Leo Santos Marrowforge · Marrowforge · 4627.00
- Employee Tracker Construction cash 3 · Maya Oliveira Marrowforge · Marrowforge · 4651.00
- Employee Tracker Construction cash 4 · Owen Santos Marrowforge · Marrowforge · 4675.00

### Crew · Sao Paulo

Table `b0239_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Employee Tracker Construction crew 1 · Mateo Oliveira Marrowforge · Marrowforge · 4614.00
- Employee Tracker Construction crew 2 · Sofia Santos Marrowforge · Marrowforge · 4638.00
- Employee Tracker Construction crew 3 · Camila Oliveira Marrowforge · Marrowforge · 4662.00
- Employee Tracker Construction crew 4 · Andre Santos Marrowforge · Marrowforge · 4686.00

### Suppliers · Employee Tracker Construction

Table `b0239_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Employee Tracker Construction supply 1 · Lucia Oliveira Marrowforge · Marrowforge · 4625.00
- Employee Tracker Construction supply 2 · Diego Santos Marrowforge · Marrowforge · 4649.00
- Employee Tracker Construction supply 3 · Valentina Oliveira Marrowforge · Marrowforge · 4673.00
- Employee Tracker Construction supply 4 · Noah Santos Marrowforge · Marrowforge · 4697.00

### Diary · Marrowforge

Table `b0239_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Employee Tracker Construction diary 1 · Isabella Oliveira Marrowforge · Marrowforge · 4636.00
- Employee Tracker Construction diary 2 · Leo Santos Marrowforge · Marrowforge · 4660.00
- Employee Tracker Construction diary 3 · Maya Oliveira Marrowforge · Marrowforge · 4684.00
- Employee Tracker Construction diary 4 · Owen Santos Marrowforge · Marrowforge · 4708.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowforge Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Oliveira Marrowforge | manager@employee-tracker-construction.test | password | Money, crew, and suppliers |
| Sofia Santos Marrowforge | staff@employee-tracker-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Employee Tracker Construction**. The first sample already there is “Employee Tracker Construction record 1 · Mateo Oliveira Marrowforge · Marrowforge”.
3. The lead checks **Money · Marrowforge** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Employee Tracker Construction**.
5. The day closes with a line on **Diary · Marrowforge**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowforge uses it for the desk assistant: draft a reply, summarize **Diary · Marrowforge**, or turn a construction note into a customer message in the language of Brazil.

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

Marrowforge uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `MARR-0239`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Employee Tracker Construction stay readable in the local script. A post, a knowledge article, or a record title from **Employee Tracker Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowforge in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

