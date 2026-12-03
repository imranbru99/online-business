# Copperwest

Open Copperwest when the desk in Shanghai needs Online Business handled beside payroll, vendors, and the week's cash.

![Dashboard of Copperwest](docs/screenshots/dashboard.svg)

Online Business is the local business desk Copperwest runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperwest
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0957`
- Three roles: owner, lead, and floor
- Sample rows that name Copperwest and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 1057 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperwest uses Online Business to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0957`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperwest only.

## Books

### Online Business

Table `b0957_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Desk note** (`desk_note`, text)
- **Quantity** (`quantity_count`, int)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Online Business record 1 · Hana Tran Copperwest · Copperwest · 3823.00
- Online Business record 2 · Kenji Nguyen Copperwest · Copperwest · 3847.00
- Online Business record 3 · Mei Tran Copperwest · Copperwest · 3871.00
- Online Business record 4 · Sora Nguyen Copperwest · Copperwest · 3895.00

### Accounts · Online Business

Table `b0957_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Online Business party 1 · Minh Tran Copperwest · Copperwest · 3834.00
- Online Business party 2 · Aya Nguyen Copperwest · Copperwest · 3858.00
- Online Business party 3 · Wei Tran Copperwest · Copperwest · 3882.00
- Online Business party 4 · Haruto Nguyen Copperwest · Copperwest · 3906.00

### Money · Copperwest

Table `b0957_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Online Business cash 1 · Linh Tran Copperwest · Copperwest · 3845.00
- Online Business cash 2 · Jiwoo Nguyen Copperwest · Copperwest · 3869.00
- Online Business cash 3 · An Tran Copperwest · Copperwest · 3893.00
- Online Business cash 4 · Riku Nguyen Copperwest · Copperwest · 3917.00

### Crew · Shanghai

Table `b0957_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Online Business crew 1 · Hana Tran Copperwest · Copperwest · 3856.00
- Online Business crew 2 · Kenji Nguyen Copperwest · Copperwest · 3880.00
- Online Business crew 3 · Mei Tran Copperwest · Copperwest · 3904.00
- Online Business crew 4 · Sora Nguyen Copperwest · Copperwest · 3928.00

### Suppliers · Online Business

Table `b0957_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Online Business supply 1 · Minh Tran Copperwest · Copperwest · 3867.00
- Online Business supply 2 · Aya Nguyen Copperwest · Copperwest · 3891.00
- Online Business supply 3 · Wei Tran Copperwest · Copperwest · 3915.00
- Online Business supply 4 · Haruto Nguyen Copperwest · Copperwest · 3939.00

### Diary · Copperwest

Table `b0957_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Online Business diary 1 · Linh Tran Copperwest · Copperwest · 3878.00
- Online Business diary 2 · Jiwoo Nguyen Copperwest · Copperwest · 3902.00
- Online Business diary 3 · An Tran Copperwest · Copperwest · 3926.00
- Online Business diary 4 · Riku Nguyen Copperwest · Copperwest · 3950.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperwest Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Copperwest | manager@online-business.test | password | Money, crew, and suppliers |
| Kenji Nguyen Copperwest | staff@online-business.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Online Business**. The first sample already there is “Online Business record 1 · Hana Tran Copperwest · Copperwest”.
3. The lead checks **Money · Copperwest** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Online Business**.
5. The day closes with a line on **Diary · Copperwest**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperwest uses it for the desk assistant: draft a reply, summarize **Diary · Copperwest**, or turn a local business note into a customer message in the language of China.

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

Copperwest uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `COPP-0957`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Online Business stay readable in the local script. A post, a knowledge article, or a record title from **Online Business** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperwest in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

