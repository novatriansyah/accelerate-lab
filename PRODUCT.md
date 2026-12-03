# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **B2B Decision Makers & Founders (Indonesia & APAC)**: Non-technical or semi-technical business owners, COOs, and product leads evaluating an engineering partner to replace fragile spreadsheets/legacy software with dependable custom systems.
- **Technical Buyers & Engineering Leads**: CTOs or IT managers verifying engineering rigor, data privacy compliance (UU PDP No. 27/2022), NDA readiness, and full IP/repository ownership before initiating a scoping call.

## Product Purpose

Accelerate Lab's public company profile presents the studio's engineering capabilities, shipped case studies, and legal credentials, guiding qualified prospects to either schedule a project consultation via `/contact` (or the interactive scoping wizard) or initiate a direct technical conversation on WhatsApp.

## Positioning

Founder-led boutique digital engineering studio operated by **PT Akselerasi Digital Mandiri** (led by Nova Triansyah Azis, 6+ years architecture experience) delivering custom operational software with Strict TDD hygiene, bilateral NDA protection, UU PDP privacy compliance, and 100% client ownership of codebases, databases, and cloud accounts.

## Operating Context

- **Evaluation & Conversion Flow**: Prospects inspect capabilities, verify real production architecture evidence (*Telaah* and *PT Sahabat Farm Indonesia*), download the official Company Profile PDF when configured, and convert via the consultation form, scoping wizard, or direct WhatsApp hotline.
- **CMS-Driven Operations**: Content (services, case studies, stats, testimonials, articles, team members, job openings, and site settings) is managed via Filament v3 admin; uploaded media lives in `storage/app/public/` on the live server (gitignored locally).

## Capabilities and Constraints

- **Framework & Delivery Stack**: Monolithic Laravel 12, Blade components, Alpine.js, Tailwind CSS v4 (`@tailwindcss/vite`), MySQL in production, SQLite in-memory for automated PHPUnit tests.
- **Technical Constraints**: Zero external Google Font `<link>` stylesheets in `<head>` (self-hosted fonts only); inline SVG icons via `<x-app-icon>`; dual-mode light/dark support (`localStorage` + `prefers-color-scheme`); zero em/en dashes (`—`/`–`); customer-centric copy free of tech-stack jargon dumps on homepage and general company pages; Careers excluded from top desktop navigation.

## Brand Commitments

- **Legal Entity & Identity**: Brand name **Accelerate Lab** (`Accelerate /> Lab` wordmark), legal operating entity **PT Akselerasi Digital Mandiri**.
- **Color Anchor**: Electric Teal (`hue 172`) calibrated for WCAG 2.2 AA contrast in both light and dark modes.
- **Honest Positioning**: Never invent metrics, testimonials, client logos, or telemetry statuses; display only CMS-backed or verifiable engineering commitments.

## Evidence on Hand

- **Case Study 1 — Telaah** (`Internal Product`, Legal Tech & AI): Automated UU PDP No. 27/2022 & KUHPer contract auditing with dual-stage PII masking + AES-256-GCM encryption (`<30 Second` audit latency, `100 MB` file capacity, `100% UU PDP` compliance).
- **Case Study 2 — Livestock Management System** (`PT Sahabat Farm Indonesia`, Agriculture): Supply-chain & farm operations platform (`35%` operational efficiency increase, `20%` waste reduction, `50%` partner farmer onboarding growth).
- **Local Visual Assets**: `public/images/logo.webp`, `public/images/og-cover.png`, and curated photography in `public/images/pages/`; live CMS uploads in `storage/app/public/` on production.
- **Absences**: Do not fabricate client logos or unseeded customer quotes; render testimonials/team photos/company-profile PDF only when active records or files exist.

## Product Principles

1. **Proof Over Claims**: Lead with real shipped architecture and verifiable outcomes rather than decorative badges or repeated ownership slogans.
2. **One Clear Conversion Path**: Direct WhatsApp chat and structured project scoping on `/contact` must match their labels honestly without modal detours.
3. **Resilient Media & Content**: Render live `/storage/` uploads seamlessly on production while degrading gracefully when gitignored files are absent locally.
4. **Visible & Accessible by Default**: Every page must read immediately without JavaScript, honor `prefers-reduced-motion`, and maintain WCAG 2.2 AA contrast in both light and dark modes.
