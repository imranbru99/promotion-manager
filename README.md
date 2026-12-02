# Primelane

Promotion Manager is the operating desk Primelane uses in Madrid for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Primelane](docs/screenshots/dashboard.svg)

Promotion Manager is the retail desk Primelane runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primelane
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0017`
- Three roles: owner, lead, and floor
- Sample rows that name Primelane and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 117 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primelane uses Promotion Manager to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0017`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primelane only.

## Books

### Promotion Manager

Table `b0017_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Promotion Manager record 1 · Elena Vogel · Primelane · 363.00
- Promotion Manager record 2 · Jonas Novak · Primelane · 387.00
- Promotion Manager record 3 · Ines Vogel · Primelane · 411.00
- Promotion Manager record 4 · Hugo Novak · Primelane · 435.00

### Accounts · Promotion Manager

Table `b0017_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Channel** (`channel_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Promotion Manager party 1 · Greta Vogel · Primelane · 374.00
- Promotion Manager party 2 · Luca Novak · Primelane · 398.00
- Promotion Manager party 3 · Freya Vogel · Primelane · 422.00
- Promotion Manager party 4 · Mateo Novak · Primelane · 446.00

### Money · Primelane

Table `b0017_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Promotion Manager cash 1 · Clara Vogel · Primelane · 385.00
- Promotion Manager cash 2 · Soren Novak · Primelane · 409.00
- Promotion Manager cash 3 · Petra Vogel · Primelane · 433.00
- Promotion Manager cash 4 · Nolan Novak · Primelane · 457.00

### Crew · Madrid

Table `b0017_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Promotion Manager crew 1 · Elena Vogel Primelane · Primelane · 396.00
- Promotion Manager crew 2 · Jonas Novak Primelane · Primelane · 420.00
- Promotion Manager crew 3 · Ines Vogel Primelane · Primelane · 444.00
- Promotion Manager crew 4 · Hugo Novak Primelane · Primelane · 468.00

### Suppliers · Promotion Manager

Table `b0017_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Promotion Manager supply 1 · Greta Vogel Primelane · Primelane · 407.00
- Promotion Manager supply 2 · Luca Novak Primelane · Primelane · 431.00
- Promotion Manager supply 3 · Freya Vogel Primelane · Primelane · 455.00
- Promotion Manager supply 4 · Mateo Novak Primelane · Primelane · 479.00

### Diary · Primelane

Table `b0017_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Promotion Manager diary 1 · Clara Vogel Primelane · Primelane · 418.00
- Promotion Manager diary 2 · Soren Novak Primelane · Primelane · 442.00
- Promotion Manager diary 3 · Petra Vogel Primelane · Primelane · 466.00
- Promotion Manager diary 4 · Nolan Novak Primelane · Primelane · 490.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primelane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Primelane | manager@promotion-manager.test | password | Money, crew, and suppliers |
| Jonas Novak Primelane | staff@promotion-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Promotion Manager**. The first sample already there is “Promotion Manager record 1 · Elena Vogel · Primelane”.
3. The lead checks **Money · Primelane** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Promotion Manager**.
5. The day closes with a line on **Diary · Primelane**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primelane uses it for the desk assistant: draft a reply, summarize **Diary · Primelane**, or turn a retail note into a customer message in the language of Spain.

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

Primelane uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `PRIM-0017`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Promotion Manager stay readable in the local script. A post, a knowledge article, or a record title from **Promotion Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primelane in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

