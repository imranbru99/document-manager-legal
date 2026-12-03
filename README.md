# Cedargate

Cedargate keeps Document Manager Legal on one screen so a professional services team in Colombo can see jobs, stock, and cash together.

![Dashboard of Cedargate](docs/screenshots/dashboard.svg)

Document Manager Legal is the professional services desk Cedargate runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedargate
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0603`
- Three roles: owner, lead, and floor
- Sample rows that name Cedargate and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 703 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedargate uses Document Manager Legal to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0603`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedargate only.

## Books

### Document Manager Legal

Table `b0603_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Document Manager Legal record 1 · Amina Chowdhury Cedargate · Cedargate · 1897.00
- Document Manager Legal record 2 · Yusuf Ahmed Cedargate · Cedargate · 1921.00
- Document Manager Legal record 3 · Noor Chowdhury Cedargate · Cedargate · 1945.00
- Document Manager Legal record 4 · Farid Ahmed Cedargate · Cedargate · 1969.00

### Accounts · Document Manager Legal

Table `b0603_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Document Manager Legal party 1 · Hana Chowdhury Cedargate · Cedargate · 1908.00
- Document Manager Legal party 2 · Imran Ahmed Cedargate · Cedargate · 1932.00
- Document Manager Legal party 3 · Sadia Chowdhury Cedargate · Cedargate · 1956.00
- Document Manager Legal party 4 · Rahim Ahmed Cedargate · Cedargate · 1980.00

### Money · Cedargate

Table `b0603_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Document Manager Legal cash 1 · Lamia Chowdhury Cedargate · Cedargate · 1919.00
- Document Manager Legal cash 2 · Kabir Ahmed Cedargate · Cedargate · 1943.00
- Document Manager Legal cash 3 · Nusrat Chowdhury Cedargate · Cedargate · 1967.00
- Document Manager Legal cash 4 · Tariq Ahmed Cedargate · Cedargate · 1991.00

### Crew · Colombo

Table `b0603_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Document Manager Legal crew 1 · Amina Chowdhury Cedargate · Cedargate · 1930.00
- Document Manager Legal crew 2 · Yusuf Ahmed Cedargate · Cedargate · 1954.00
- Document Manager Legal crew 3 · Noor Chowdhury Cedargate · Cedargate · 1978.00
- Document Manager Legal crew 4 · Farid Ahmed Cedargate · Cedargate · 2002.00

### Suppliers · Document Manager Legal

Table `b0603_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Document Manager Legal supply 1 · Hana Chowdhury Cedargate · Cedargate · 1941.00
- Document Manager Legal supply 2 · Imran Ahmed Cedargate · Cedargate · 1965.00
- Document Manager Legal supply 3 · Sadia Chowdhury Cedargate · Cedargate · 1989.00
- Document Manager Legal supply 4 · Rahim Ahmed Cedargate · Cedargate · 2013.00

### Diary · Cedargate

Table `b0603_diary`.

- **Entry** (`entry_title`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Document Manager Legal diary 1 · Lamia Chowdhury Cedargate · Cedargate · 1952.00
- Document Manager Legal diary 2 · Kabir Ahmed Cedargate · Cedargate · 1976.00
- Document Manager Legal diary 3 · Nusrat Chowdhury Cedargate · Cedargate · 2000.00
- Document Manager Legal diary 4 · Tariq Ahmed Cedargate · Cedargate · 2024.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedargate Owner | admin@example.com | password | Every book, settings, and users |
| Amina Chowdhury Cedargate | manager@document-manager-legal.test | password | Money, crew, and suppliers |
| Yusuf Ahmed Cedargate | staff@document-manager-legal.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Document Manager Legal**. The first sample already there is “Document Manager Legal record 1 · Amina Chowdhury Cedargate · Cedargate”.
3. The lead checks **Money · Cedargate** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Document Manager Legal**.
5. The day closes with a line on **Diary · Cedargate**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedargate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedargate uses it for the desk assistant: draft a reply, summarize **Diary · Cedargate**, or turn a professional services note into a customer message in the language of Sri Lanka.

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

Cedargate uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `CEDA-0603`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Document Manager Legal stay readable in the local script. A post, a knowledge article, or a record title from **Document Manager Legal** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedargate in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

