# Laravel Clean ERP & Double-Entry Ledger API

[![PHP Lint CI](https://github.com/syednaimulhassan/laravel-clean-erp-ledger-api/actions/workflows/ci.yml/badge.svg)](https://github.com/syednaimulhassan/laravel-clean-erp-ledger-api/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Architecture](https://img.shields.io/badge/Architecture-Clean%20%2F%20SOLID-0F766E)](#architecture)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

A production-oriented reference architecture demonstrating **Clean Architecture**, **SOLID principles**, **Multi-Tenant Inventory Stock Control**, and **Atomic Double-Entry Accounting** in Laravel.

> Built to illustrate maintainable backend patterns for SaaS ERP, POS, and Financial Accounting platforms without exposing proprietary client codebases.

---

## Architecture

```mermaid
flowchart LR
    Client["REST Client / Vue / Mobile POS"] --> Controller["Api\\V1\\Controller (Thin HTTP Layer)"]
    Controller --> Request["FormRequest Validation"]
    Controller --> Service["Domain Services (DoubleEntryLedgerService / InventoryStockService)"]
    Service --> DTO["Strict PHP 8.2+ Readonly DTOs & Enums"]
    Service --> Contract["Repository Contracts (Interfaces)"]
    Contract --> DB["MySQL / PostgreSQL (Composite Multi-Tenant Indexes)"]
    Controller --> Resource["API Resource Transformers"]
```

### Core Engineering Principles
- **Thin Controllers, Rich Domain Services**: HTTP controllers handle only request validation, service delegation, and API resource serialization.
- **Strict Double-Entry Invariant**: Every journal entry must balance (`sum(debits) === sum(credits)`) inside an atomic database transaction, or an `UnbalancedLedgerException` is thrown before persistence.
- **Concurrency-Safe Inventory Movements**: Weighted Average Cost (WAC) valuation and negative-stock guards prevent race conditions during concurrent POS checkouts.
- **Multi-Tenant Isolation**: Every table and repository contract enforces `store_id` scoping with composite indexes `(store_id, ...)`.
- **Dependency Inversion**: Domain services depend on repository contracts (`LedgerRepositoryInterface`, `StockMovementRepositoryInterface`) for clean unit testing without database coupling.

---

## Project Structure

```text
app/
├── Contracts/
│   ├── LedgerRepositoryInterface.php
│   └── StockMovementRepositoryInterface.php
├── DTOs/
│   ├── JournalEntryDTO.php
│   └── JournalLineDTO.php
├── Enums/
│   └── StockMovementType.php
├── Exceptions/
│   ├── InsufficientStockException.php
│   └── UnbalancedLedgerException.php
├── Http/
│   ├── Controllers/Api/V1/StockMovementController.php
│   ├── Requests/StoreStockMovementRequest.php
│   └── Resources/StockMovementResource.php
└── Services/
    ├── DoubleEntryLedgerService.php
    └── InventoryStockService.php
database/
└── migrations/
    └── 2026_01_01_000001_create_ledger_tables.php
routes/
└── api.php
tests/
└── Unit/
    ├── DoubleEntryLedgerServiceTest.php
    └── InventoryStockServiceTest.php
```

---

## Key Features

### 1. Double-Entry Accounting Ledger (`DoubleEntryLedgerService`)
- Enforces strict debit/credit equality (`bccomp` / scaled precision) before committing.
- Prevents zero-amount or single-sided journal entries.
- Generates store-scoped Trial Balance summaries.

### 2. Multi-Tenant Inventory Stock API (`InventoryStockService`)
- Supports typed movements via backed PHP 8.2 Enums (`PURCHASE`, `SALE`, `TRANSFER_IN`, `TRANSFER_OUT`, `ADJUSTMENT`).
- Automatically computes **Weighted Average Cost (WAC)** on inbound stock.
- Blocks overselling with `InsufficientStockException` on outbound stock.

---

## Running Tests

```bash
composer install
vendor/bin/phpunit
```

---

## Author

**Syed Naim Ul Hassan** — Full-Stack Software Engineer & ERP Architect at [NSM Limited](https://nsmlimited.com)  
GitHub: [@syednaimulhassan](https://github.com/syednaimulhassan)
