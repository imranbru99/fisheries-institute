# Fishinstspan Fisheries Institute

<p align="center">
  <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1800&q=80" alt="Fishinstspan campus hero" width="100%" />
</p>

<p align="center">
  <strong>San Diego fisheries institute with skills diagnostics, subject coaching, and parent progress reviews families can trust.</strong><br/>
  <em>San Diego, CA · Laravel 13 + Filament 3 institution platform</em>
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img alt="Filament" src="https://img.shields.io/badge/Filament-3-FDAE4B?style=for-the-badge" />
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img alt="SQLite/MySQL" src="https://img.shields.io/badge/DB-SQLite%20%7C%20MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img alt="AI Ready" src="https://img.shields.io/badge/AI-OpenAI%20%7C%20Gemini-10A37F?style=for-the-badge" />
</p>

Complete fisheries institute website a real campus can run day one: marketing site, admissions CRM, scheduling, invoicing, inventory, knowledge base, and AI assistants in one Laravel app.

## Why this repo
- Institution-ready public site with hero, programs, about, contact, blog, and knowledge base
- Full Filament admin ERP with roles, reports, settings, and seeded walkthrough data
- 🐟 Service pages for marine skills diagnostic, stock assessment coaching, marine biology literacy block, b street dock lab, coastal fisheries cohort & harbor master progress review
- WhatsApp float + FAQ-trained public chatbot (live when API keys are set)

## Public website
- Marketing home with hero, proof metrics, and program highlights
- Dedicated service/program pages for the fisheries institute offer set
- Blog / campus journal with seeded posts
- Knowledge base (issues, guides, admin notes, troubleshooting)
- Contact form that saves leads to the database
- Floating WhatsApp button
- Public AI chatbot (FAQ demo mode without keys)

## Admin ERP (`/admin`)
- Customers / families / institutional clients
- Jobs / enrollments / program cases
- Inventory & products (tuition packs + supplies)
- Invoices & payments
- Appointments / campus scheduling
- Roles: Admin, Manager, Staff (Spatie Permission)
- Reports dashboard with stats and charts
- Company settings
- AI Studio: content drafts, automation ideas, troubleshooting help
- Seeded demo data for a complete walkthrough
- Lead pipeline with scoring, follow-ups, and conversion into estimates
- Estimates with line items, validity dates, and acceptance tracking
- Work orders with priority, checklists, scheduling, and assignment
- Vendor directory, purchase orders, and expenses
- Employee roster, time entries, and asset assignments
- Service contracts/retainers with billing cycle and renewals
- Invoice line items, payment terms, and receivables widgets

## Program catalog

| Slug | Program | Summary |
|------|---------|---------|
| `marine-skills-diagnostic` | Marine Skills Diagnostic | Baseline skills map before the first tutoring pack. |
| `stock-assessment-coaching` | Stock Assessment Coaching | Concept rebuilds and practice sets by grade band. |
| `marine-biology-literacy-block` | Marine Biology Literacy Block | Decoding, fluency, and comprehension coaching. |
| `b-street-dock-lab` | B Street Dock Lab | Supervised after-school work with start rituals. |
| `coastal-fisheries-cohort` | Coastal Fisheries Cohort | Peer cohorts with shared goals and check-ins. |
| `harbor-master-progress-review` | Harbor Master Progress Review | Monthly reviews with next-step goals. |

## AI assistants
- Public chatbot widget
- Admin content generator
- Automation suggestions panel
- Troubleshooting assistant
- OpenAI or Gemini via HTTP — FAQ demo mode when keys are empty

## Technology

| Layer | Stack |
|-------|--------|
| Backend | Laravel 13, PHP 8.3+ |
| Admin | Filament 3 |
| UI | Livewire, Alpine.js, Tailwind CSS |
| Auth / roles | Spatie Laravel Permission |
| Database | MySQL or SQLite (local demo) |
| AI | OpenAI / Gemini REST (`App\Services\AiService`) |
| Tooling | Composer, Vite, Artisan |

## Screenshots

| Hero | Campus life | Ops mood |
|------|-------------|----------|
| ![Fishinstspan hero](https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1800&q=80) | ![Fishinstspan campus](https://images.unsplash.com/photo-1559827278-e6a41d25d24d?auto=format&fit=crop&w=1400&q=80) | ![Fishinstspan ops](https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=80) |

| Program A | Program B | Program C |
|-----------|-----------|-----------|
| ![Fishinstspan program 1](https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1200&q=80) | ![Fishinstspan program 2](https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80) | ![Fishinstspan program 3](https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1200&q=80) |

## Getting started

```bash
git clone https://github.com/imranbru99/fisheries-institute.git
cd fisheries-institute
composer install
cp .env.example .env
php artisan key:generate
# SQLite demo: create database/database.sqlite if needed
php artisan migrate --seed
php artisan serve
```

| Surface | URL |
|---------|-----|
| Public site | http://localhost:8000 |
| Admin | http://localhost:8000/admin |

**Demo login:** `admin@example.com` / `password`

Optional in `.env`:

```
OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini
GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash
```

## Live demo
Deploy to Forge, Vapor, or any PHP 8.3+ host, then replace this section with your public URL.

Phone: (619) 555-2603 · Email: hello@fishinstspanfisheries.example · Area: San Diego, La Jolla, Chula Vista, Oceanside & San Diego County

---

## Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| Primary Portfolio | imrandev.bd | Visit Site |
| Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages |
| LinkedIn Profile | linkedin.com/in/imranbru99 | Connect |
| GitHub Profile | github.com/imranbru99 | Follow |
| WhatsApp Direct | +880 1576-918420 | Chat Now |
| Direct Email | me@imrandev.bd | Send Email |
| X (Twitter) | @imrandev_bd | Follow |
| YouTube Tech | @ImranDevBD | Subscribe |

