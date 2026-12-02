# Elmworks

Restaurant Order Manager is the operating desk Elmworks uses in Osaka for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Elmworks](docs/screenshots/dashboard.svg)

Restaurant Order Manager is the restaurant desk Elmworks runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmworks
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMW-0081`
- Three roles: owner, lead, and floor
- Sample rows that name Elmworks and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 181 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmworks uses Restaurant Order Manager to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMW-0081`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmworks only.

## Books

### Restaurant Order Manager

Table `b0081_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Restaurant Order Manager record 1 · Hana Sato Elmworks · Elmworks · 1579.00
- Restaurant Order Manager record 2 · Kenji Suzuki Elmworks · Elmworks · 1603.00
- Restaurant Order Manager record 3 · Mei Sato Elmworks · Elmworks · 1627.00
- Restaurant Order Manager record 4 · Sora Suzuki Elmworks · Elmworks · 1651.00

### Accounts · Restaurant Order Manager

Table `b0081_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Phone** (`phone_no`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Restaurant Order Manager party 1 · Minh Sato Elmworks · Elmworks · 1590.00
- Restaurant Order Manager party 2 · Aya Suzuki Elmworks · Elmworks · 1614.00
- Restaurant Order Manager party 3 · Wei Sato Elmworks · Elmworks · 1638.00
- Restaurant Order Manager party 4 · Haruto Suzuki Elmworks · Elmworks · 1662.00

### Money · Elmworks

Table `b0081_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Restaurant Order Manager cash 1 · Linh Sato Elmworks · Elmworks · 1601.00
- Restaurant Order Manager cash 2 · Jiwoo Suzuki Elmworks · Elmworks · 1625.00
- Restaurant Order Manager cash 3 · An Sato Elmworks · Elmworks · 1649.00
- Restaurant Order Manager cash 4 · Riku Suzuki Elmworks · Elmworks · 1673.00

### Crew · Osaka

Table `b0081_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Restaurant Order Manager crew 1 · Hana Sato Elmworks · Elmworks · 1612.00
- Restaurant Order Manager crew 2 · Kenji Suzuki Elmworks · Elmworks · 1636.00
- Restaurant Order Manager crew 3 · Mei Sato Elmworks · Elmworks · 1660.00
- Restaurant Order Manager crew 4 · Sora Suzuki Elmworks · Elmworks · 1684.00

### Suppliers · Restaurant Order Manager

Table `b0081_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Restaurant Order Manager supply 1 · Minh Sato Elmworks · Elmworks · 1623.00
- Restaurant Order Manager supply 2 · Aya Suzuki Elmworks · Elmworks · 1647.00
- Restaurant Order Manager supply 3 · Wei Sato Elmworks · Elmworks · 1671.00
- Restaurant Order Manager supply 4 · Haruto Suzuki Elmworks · Elmworks · 1695.00

### Diary · Elmworks

Table `b0081_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Restaurant Order Manager diary 1 · Linh Sato Elmworks · Elmworks · 1634.00
- Restaurant Order Manager diary 2 · Jiwoo Suzuki Elmworks · Elmworks · 1658.00
- Restaurant Order Manager diary 3 · An Sato Elmworks · Elmworks · 1682.00
- Restaurant Order Manager diary 4 · Riku Suzuki Elmworks · Elmworks · 1706.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmworks Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Elmworks | manager@restaurant-order-manager.test | password | Money, crew, and suppliers |
| Kenji Suzuki Elmworks | staff@restaurant-order-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Order Manager**. The first sample already there is “Restaurant Order Manager record 1 · Hana Sato Elmworks · Elmworks”.
3. The lead checks **Money · Elmworks** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Restaurant Order Manager**.
5. The day closes with a line on **Diary · Elmworks**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmworks uses it for the desk assistant: draft a reply, summarize **Diary · Elmworks**, or turn a restaurant note into a customer message in the language of Japan.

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

Elmworks uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `ELMW-0081`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Order Manager stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Order Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmworks in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

