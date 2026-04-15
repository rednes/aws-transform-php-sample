# FuelPHP Wiki Application — Comprehensive Codebase Analysis

> **Migration Context**: FuelPHP 1.8.2 → Laravel 13 | ルーティング、コントローラー、モデル、ビューの構造と依存関係に焦点

## 📋 Table of Contents

### Root-Level Documents
- [Project Overview](./project-overview.md) — Technology stack, purpose, and project summary
- [Technical Debt Report](./technical-debt-report.md) — ⚠️ **Critical** — AWS Transformation Recommendation & prioritized debt summary

### 🏗️ Architecture
- [System Overview](./architecture/system-overview.md) — High-level system architecture and request lifecycle
- [Components](./architecture/components.md) — Major system components and their responsibilities
- [Dependencies](./architecture/dependencies.md) — Internal and external dependency mapping with versions
- [Patterns](./architecture/patterns.md) — Architectural and design patterns (MVC+Presenter)

### 🔄 Behavior *(Early Access)*
- [Business Logic](./behavior/business-logic.md) — CRUD business rules and data validation
- [Workflows](./behavior/workflows.md) — Wiki CRUD operation flows
- [Decision Logic](./behavior/decision-logic.md) — Decision trees and conditional branching
- [Error Handling](./behavior/error-handling.md) — Exception patterns and recovery strategies

### 📊 Diagrams
- [Structural Diagrams](./diagrams/structural/) — Component and class diagrams
- [Behavioral Diagrams](./diagrams/behavioral/) — Sequence and activity diagrams
- [Architecture Diagrams](./diagrams/architecture/) — System context and deployment diagrams

### ⚠️ Technical Debt
- [Summary](./technical-debt/summary.md) — Overview of all technical debt findings
- [Outdated Components](./technical-debt/outdated-components.md) — EOL/deprecated components analysis
- [Maintenance Burden](./technical-debt/maintenance-burden.md) — Areas requiring significant maintenance
- [Remediation Plan](./technical-debt/remediation-plan.md) — Prioritized action items with upgrade paths

### 📖 Reference
- [Program Structure](./reference/program-structure.md) — Complete structural hierarchy
- [Interfaces](./reference/interfaces.md) — Public APIs and contracts
- [Data Models](./reference/data-models.md) — Type definitions and relationships
- [API Reference](./reference/api-reference.md) — Controller actions and model methods

### 📈 Analysis
- [Code Metrics](./analysis/code-metrics.md) — Complexity measurements and quality indicators
- [Complexity Analysis](./analysis/complexity-analysis.md) — Cyclomatic complexity and code quality
- [Dependency Analysis](./analysis/dependency-analysis.md) — Internal and external dependency mapping
- [Security Patterns](./analysis/security-patterns.md) — Security implementations and vulnerabilities

### 🔀 Migration (FuelPHP 1.8 → Laravel 13)
- [Component Order](./migration/component-order.md) — Ordered migration plan with component mapping
- [Test Specifications](./migration/test-specifications.md) — Test cases for migration validation
- [Validation Criteria](./migration/validation-criteria.md) — Success criteria for completed migration

### 🔧 Specialized
- [Database & Query Patterns](./specialized/database-patterns.md) — Schema and ORM usage patterns
- [UI Components](./specialized/ui-components.md) — Bootstrap-based wiki interface documentation

---

## Quick Start

This documentation ecosystem provides a comprehensive analysis of a **FuelPHP 1.8.2 Wiki Application** designed to inform a migration to **Laravel 13**. The application is a simple wiki system with CRUD operations for pages, running on PHP 7.4 with MySQL 8.0 via Docker.

### Key Findings
1. **Critical Technical Debt**: FuelPHP 1.8.2 is EOL/abandoned, PHP 7.4 is EOL — see [Technical Debt Report](./technical-debt-report.md)
2. **Small, Well-Structured Codebase**: ~165K total LOC (framework included), ~500 LOC application code
3. **Clear Migration Path**: MVC+Presenter maps well to Laravel's MVC+View Composer pattern

### Source Code Location
All application source code resides under `fuelphp/fuel/app/`:
- **Controller**: `fuelphp/fuel/app/classes/controller/wiki.php`
- **Model**: `fuelphp/fuel/app/classes/model/page.php`
- **Presenters**: `fuelphp/fuel/app/classes/presenter/wiki/{index,view,create,edit}.php`
- **Views**: `fuelphp/fuel/app/views/{template.php, wiki/*.php}`
- **Config**: `fuelphp/fuel/app/config/{config.php, routes.php, db.php, <env>/db.php}`
