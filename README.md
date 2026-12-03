# Umberpost

Umberpost keeps Soil Tracker on one screen so a agriculture team in Jakarta can see jobs, stock, and cash together.

![Dashboard of Umberpost](docs/screenshots/dashboard.svg)

Soil Tracker is the agriculture desk Umberpost runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umberpost
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0547`
- Three roles: owner, lead, and floor
- Sample rows that name Umberpost and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 647 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umberpost uses Soil Tracker to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0547`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umberpost only.

## Books

### Soil Tracker

Table `b0547_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Owner** (`owner_name`, string)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Soil Tracker record 1 · Hana Tran Umberpost · Umberpost · 833.00
- Soil Tracker record 2 · Kenji Nguyen Umberpost · Umberpost · 857.00
- Soil Tracker record 3 · Mei Tran Umberpost · Umberpost · 881.00
- Soil Tracker record 4 · Sora Nguyen Umberpost · Umberpost · 905.00

### Accounts · Soil Tracker

Table `b0547_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Opened** (`opened_on`, date)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Soil Tracker party 1 · Minh Tran Umberpost · Umberpost · 844.00
- Soil Tracker party 2 · Aya Nguyen Umberpost · Umberpost · 868.00
- Soil Tracker party 3 · Wei Tran Umberpost · Umberpost · 892.00
- Soil Tracker party 4 · Haruto Nguyen Umberpost · Umberpost · 916.00

### Money · Umberpost

Table `b0547_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Soil Tracker cash 1 · Linh Tran Umberpost · Umberpost · 855.00
- Soil Tracker cash 2 · Jiwoo Nguyen Umberpost · Umberpost · 879.00
- Soil Tracker cash 3 · An Tran Umberpost · Umberpost · 903.00
- Soil Tracker cash 4 · Riku Nguyen Umberpost · Umberpost · 927.00

### Crew · Jakarta

Table `b0547_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Soil Tracker crew 1 · Hana Tran Umberpost · Umberpost · 866.00
- Soil Tracker crew 2 · Kenji Nguyen Umberpost · Umberpost · 890.00
- Soil Tracker crew 3 · Mei Tran Umberpost · Umberpost · 914.00
- Soil Tracker crew 4 · Sora Nguyen Umberpost · Umberpost · 938.00

### Suppliers · Soil Tracker

Table `b0547_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Soil Tracker supply 1 · Minh Tran Umberpost · Umberpost · 877.00
- Soil Tracker supply 2 · Aya Nguyen Umberpost · Umberpost · 901.00
- Soil Tracker supply 3 · Wei Tran Umberpost · Umberpost · 925.00
- Soil Tracker supply 4 · Haruto Nguyen Umberpost · Umberpost · 949.00

### Diary · Umberpost

Table `b0547_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Soil Tracker diary 1 · Linh Tran Umberpost · Umberpost · 888.00
- Soil Tracker diary 2 · Jiwoo Nguyen Umberpost · Umberpost · 912.00
- Soil Tracker diary 3 · An Tran Umberpost · Umberpost · 936.00
- Soil Tracker diary 4 · Riku Nguyen Umberpost · Umberpost · 960.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umberpost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Umberpost | manager@soil-tracker.test | password | Money, crew, and suppliers |
| Kenji Nguyen Umberpost | staff@soil-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Soil Tracker**. The first sample already there is “Soil Tracker record 1 · Hana Tran Umberpost · Umberpost”.
3. The lead checks **Money · Umberpost** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Soil Tracker**.
5. The day closes with a line on **Diary · Umberpost**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umberpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umberpost uses it for the desk assistant: draft a reply, summarize **Diary · Umberpost**, or turn a agriculture note into a customer message in the language of Indonesia.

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

Umberpost uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `UMBE-0547`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Soil Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Soil Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umberpost in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

