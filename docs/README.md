# SIMRS Hasta Husada — Laravel Rebuild Documentation

> **Purpose of this folder:** A complete, AI-agent-consumable specification for rebuilding the
> existing **CodeIgniter 4** Hospital Information System (SIMRS) as a modern **Laravel** application.
>
> These documents are written so an autonomous coding agent (or a human team) can recreate the system
> module-by-module without access to the original source. Every module spec lists its routes,
> controller actions, data tables, views, and business rules.

---

## What this system is

**SIMRS** (Sistem Informasi Manajemen Rumah Sakit) is a full hospital information system for an
Indonesian hospital (RS Hasta Husada). It covers the complete patient journey:

- Patient registration (rajal/outpatient, ranap/inpatient, IGD/ER)
- Electronic Medical Records (Rekam Medis) + nursing care plans (Askep/Askeb based on SDKI/SLKI/SIKI)
- Pharmacy & logistics (Farmasi) — prescriptions, sales, inventory, procurement
- Laboratory, Radiology, Operating Theatre (Kamar Operasi), Nutrition (Gizi)
- Billing & payment (Pembayaran/Keuangan)
- BPJS integration (VClaim, Antrean, e-Klaim INA-CBG / Casemix)
- SatuSehat (national health data interoperability)
- HRD, queue management (Antrian), reporting, infection control (PPI), case management (MPP)

### Scale (measured from the live codebase)

| Layer | Count |
|-------|-------|
| Controllers | 43 |
| Controller public methods | ~2,300 |
| Controller LOC | ~43,500 |
| Models | 52 |
| View files (Blade targets) | 1,461 |
| Databases (MySQL) | 4 |
| Tables (total) | 295 |
| Major functional modules | 43 |

---

## How to use these docs (for an AI agent)

1. **Read [`AGENTS.md`](./AGENTS.md) first.** It defines coding conventions, the order of work,
   guardrails, and the definition of done for each module.
2. **Read the foundation set** (below) to understand global architecture before touching any module.
3. **Pick a module** from [`modules/`](./modules/) and implement it end-to-end:
   migration → model → policy → controller → routes → Blade views → tests.
4. **Follow the dependency order** in [`03-migration-strategy.md`](./03-migration-strategy.md).
   Build the foundation (auth, menu, master data) before transactional modules.

---

## Document index

### Foundation (read in order)
| Doc | Contents |
|-----|----------|
| [`00-overview.md`](./00-overview.md) | Domain glossary (Indonesian↔English), system map, user roles |
| [`01-architecture.md`](./01-architecture.md) | CI4 architecture as-is → target Laravel architecture |
| [`02-tech-stack-mapping.md`](./02-tech-stack-mapping.md) | CI4 feature → Laravel equivalent, package choices |
| [`03-migration-strategy.md`](./03-migration-strategy.md) | Build order, dependency graph, data migration plan |
| [`04-database.md`](./04-database.md) | The 4 databases, multi-connection strategy, key tables |
| [`05-auth-and-rbac.md`](./05-auth-and-rbac.md) | Login, sessions, menu-based permissions, `enc_dec` IDs |
| [`06-conventions.md`](./06-conventions.md) | Naming, DataTables pattern, view templates, helpers |
| [`07-integrations.md`](./07-integrations.md) | BPJS VClaim/Antrean, e-Klaim, SatuSehat, sockets, printing |

### Module specifications
All 43 modules are documented in [`modules/`](./modules/). See
[`modules/README.md`](./modules/README.md) for the full catalog grouped by domain.

### Reference data (machine-readable)
Extracted JSON used to generate these docs lives in [`reference/`](./reference/):
- `controllers.json` — every controller, its methods, view mappings, menu IDs
- `models.json` — every model with its table + DB group
- `db_tables.json` — full table inventory per database

---

## Target stack (summary)

- **Laravel 11** (PHP 8.2+)
- **MySQL 8** — 4 connections preserved (main, antrian, farmasi, genlogs)
- **Blade** + **AdminLTE 3** (the CI4 app already uses AdminLTE; keep the look)
- **Livewire 3** *or* Blade + jQuery DataTables (server-side) — see `02-tech-stack-mapping.md`
- **Laravel Sanctum/Fortify** for auth, **spatie/laravel-permission** for RBAC
- **dompdf / barryvdh/laravel-dompdf** for printed documents (replaces existing dompdf usage)
- **Queues** (database/redis) for BPJS & SatuSehat async pushes

> Full rationale and alternatives in [`02-tech-stack-mapping.md`](./02-tech-stack-mapping.md).
