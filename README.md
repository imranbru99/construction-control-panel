# Quietyard

Construction Control Panel is the operating desk Quietyard uses in Osaka for construction work: customers, stock, money, and the people on the site.

![Dashboard of Quietyard](docs/screenshots/dashboard.svg)

Construction Control Panel is the construction desk Quietyard runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietyard
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0265`
- Three roles: owner, lead, and floor
- Sample rows that name Quietyard and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 365 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietyard uses Construction Control Panel to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0265`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietyard only.

## Books

### Construction Control Panel

Table `b0265_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Quantity** (`quantity_count`, int)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Construction Control Panel record 1 · Hana Tan Quietyard · Quietyard · 275.00
- Construction Control Panel record 2 · Kenji Pham Quietyard · Quietyard · 299.00
- Construction Control Panel record 3 · Mei Tan Quietyard · Quietyard · 323.00
- Construction Control Panel record 4 · Sora Pham Quietyard · Quietyard · 347.00

### Accounts · Construction Control Panel

Table `b0265_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Construction Control Panel party 1 · Minh Tan Quietyard · Quietyard · 286.00
- Construction Control Panel party 2 · Aya Pham Quietyard · Quietyard · 310.00
- Construction Control Panel party 3 · Wei Tan Quietyard · Quietyard · 334.00
- Construction Control Panel party 4 · Haruto Pham Quietyard · Quietyard · 358.00

### Money · Quietyard

Table `b0265_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Construction Control Panel cash 1 · Linh Tan Quietyard · Quietyard · 297.00
- Construction Control Panel cash 2 · Jiwoo Pham Quietyard · Quietyard · 321.00
- Construction Control Panel cash 3 · An Tan Quietyard · Quietyard · 345.00
- Construction Control Panel cash 4 · Riku Pham Quietyard · Quietyard · 369.00

### Crew · Osaka

Table `b0265_crew`.

- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Construction Control Panel crew 1 · Hana Tan Quietyard · Quietyard · 308.00
- Construction Control Panel crew 2 · Kenji Pham Quietyard · Quietyard · 332.00
- Construction Control Panel crew 3 · Mei Tan Quietyard · Quietyard · 356.00
- Construction Control Panel crew 4 · Sora Pham Quietyard · Quietyard · 380.00

### Suppliers · Construction Control Panel

Table `b0265_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Construction Control Panel supply 1 · Minh Tan Quietyard · Quietyard · 319.00
- Construction Control Panel supply 2 · Aya Pham Quietyard · Quietyard · 343.00
- Construction Control Panel supply 3 · Wei Tan Quietyard · Quietyard · 367.00
- Construction Control Panel supply 4 · Haruto Pham Quietyard · Quietyard · 391.00

### Diary · Quietyard

Table `b0265_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Construction Control Panel diary 1 · Linh Tan Quietyard · Quietyard · 330.00
- Construction Control Panel diary 2 · Jiwoo Pham Quietyard · Quietyard · 354.00
- Construction Control Panel diary 3 · An Tan Quietyard · Quietyard · 378.00
- Construction Control Panel diary 4 · Riku Pham Quietyard · Quietyard · 402.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietyard Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Quietyard | manager@construction-control-panel.test | password | Money, crew, and suppliers |
| Kenji Pham Quietyard | staff@construction-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Control Panel**. The first sample already there is “Construction Control Panel record 1 · Hana Tan Quietyard · Quietyard”.
3. The lead checks **Money · Quietyard** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Construction Control Panel**.
5. The day closes with a line on **Diary · Quietyard**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietyard uses it for the desk assistant: draft a reply, summarize **Diary · Quietyard**, or turn a construction note into a customer message in the language of Japan.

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

Quietyard uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `QUIE-0265`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Construction Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietyard in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

