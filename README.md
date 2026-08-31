# 🏗️ Al Sawy Waterproofing & Thermal Insulation Engine
### Enterprise-Grade Bilingual Web Platform & Content Management Engine

<p align="center">
  <img src="assets/images/logo.png" alt="Al Sawy Logo" width="180" style="border-radius: 12px; margin-bottom: 15px;" />
</p>

<p align="center">
  <strong>A high-performance, zero-dependency PHP 8+ MVC platform built with custom architecture, deep SEO orchestration, real-time analytics, and enterprise security.</strong>
</p>

<p align="center">
  <a href="#-architecture"><img src="https://img.shields.io/badge/Architecture-Custom%20MVC-blue?style=for-the-badge&logo=codeigniter" alt="MVC" /></a>
  <a href="#-requirements"><img src="https://img.shields.io/badge/PHP-8.0%20%7C%208.1%20%7C%208.2%20%7C%208.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version" /></a>
  <a href="#-database-schema"><img src="https://img.shields.io/badge/Database-MySQL%208.0%20%7C%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" /></a>
  <a href="#-security-core"><img src="https://img.shields.io/badge/Security-Argon2id%20%2B%20CSRF%20%2B%20RateLimit-success?style=for-the-badge&logo=shield" alt="Security" /></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License" /></a>
</p>

---

## 📑 Table of Contents

- [Overview](#-overview)
- [System Architecture](#-system-architecture)
- [Key Features](#-key-features)
  - [Core Framework Engine](#1-core-framework-engine)
  - [SEO & Geo-Targeting Matrix](#2-seo--geo-targeting-matrix)
  - [Telemetry & Analytics Engine](#3-telemetry--analytics-engine)
  - [Security Hardening](#4-security-hardening)
  - [Administrative Command Center](#5-administrative-command-center)
  - [Bilingual & RTL Localization](#6-bilingual--rtl-localization)
- [Directory Structure](#-directory-structure)
- [System Requirements](#-system-requirements)
- [Quick Start & Installation](#-quick-start--installation)
  - [Docker Setup (Recommended)](#docker-environment)
  - [Manual LAMP / XAMPP Setup](#manual-installation)
- [Database Schema & Migrations](#-database-schema--migrations)
- [Default Admin Credentials](#-default-admin-credentials)
- [API & Extensibility](#-api--extensibility)
- [Security & Hardening Guidelines](#-security--hardening-guidelines)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🌟 Overview

The **Al Sawy Waterproofing & Thermal Insulation Engine** is a modern, monolithic web application engineered specifically for the construction and insulation engineering industry. Unlike bloated third-party CMS platforms, this repository is built on top of a **clean, lightweight, custom PHP 8 MVC architecture** designed for sub-50ms server response times, high concurrent throughput, and maximum code maintainability.

### Why this architecture?
- **Zero Bloat:** Zero third-party runtime framework dependencies. Minimal memory footprint (< 4MB per request).
- **Extreme Speed:** Native PDO database singleton with prepared query execution.
- **Deep Technical SEO:** Native Schema.org JSON-LD generation with automated Egyptian GEO-targeting schema.
- **Robust Security:** Defense-in-depth design pattern (CSRF protection, Argon2id password hashing, strict rate-limiting, and MIME-type validation).

---

## 🏛️ System Architecture

```mermaid
flowchart TD
    Client([🌐 Client Request / Browser]) --> FrontController["index.php (Front Controller)"]
    
    subgraph Core Layer ["⚙️ Core Framework Engine"]
        FrontController --> Router["core/Router.php"]
        Router --> Security["core/Security.php (CSRF, RateLimit, Sanitizer)"]
        Security --> Language["core/Language.php (AR/EN Context)"]
        Language --> ControllerDispatcher{"Controller Dispatcher"}
    end

    subgraph Controller Layer ["🎮 Application Controllers"]
        ControllerDispatcher -->|Frontend| FrontControllers["Controllers\n(Home, Service, Project, Blog, etc.)"]
        ControllerDispatcher -->|Admin Panel| AdminControllers["Controllers/admin\n(Dashboard, Analytics, Blog, Backup, etc.)"]
        ControllerDispatcher -->|REST API| ApiController["ApiController.php"]
    end

    subgraph Business & Data Layer ["💾 Models & Persistence"]
        FrontControllers & AdminControllers & ApiController --> Models["Models (ActiveRecord & QueryBuilder)"]
        Models --> DBPool["core/Database.php (PDO Singleton)"]
        DBPool --> MySQL[("🗄️ MySQL / MariaDB Database")]
        Models --> Cache["core/Cache.php (File-based Caching)"]
    end

    subgraph Presentation Layer ["🖥️ Views & Output"]
        FrontControllers --> Views["views/ (HTML5 + CSS3 + ES6 Modules)"]
        AdminControllers --> AdminViews["views/admin/ (Interactive Dashboard UI)"]
        ApiController --> JSONOut["JSON Response (RESTful Standards)"]
    end

    subgraph Analytics Subsystem ["📊 Telemetry Subsystem"]
        FrontController -.-> Tracker["analytics/tracker.php (Async IP & Geo Logging)"]
        Tracker -.-> AnalyticsDB[("Analytics Tables")]
    end
```

---

## 🚀 Key Features

### 1. Core Framework Engine
- **Custom MVC Core:** Clean separation of concerns (`Router`, `Controller`, `Model`, `View`, `Database`, `Session`, `Security`, `Cache`).
- **Dynamic Routing Engine:** Supports path parameterization, HTTP method constraints (`GET`, `POST`, `PUT`, `DELETE`), middleware chaining, and automated regex matching.
- **Micro Query Builder & Model Layer:** Rapid data querying with built-in parameter binding, pagination helpers, and transaction management.
- **Smart Asset Pipeline:** Modular CSS3 styling built on CSS Custom Properties (Variables), semantic HTML5, and vanilla ES6+ components without external bundler overhead.

### 2. SEO & Geo-Targeting Matrix
- **Schema.org Structured Data Engine (`core/SEO.php`):**
  - `LocalBusiness` / `HomeAndConstructionBusiness` Schema with geo-coordinates, working hours, and physical service regions.
  - `Service` Schema with detailed process breakdown and warranty parameters.
  - `Article` / `BlogPosting` Schema for industry articles and knowledge base.
  - `BreadcrumbList` Schema for instant search engine breadcrumb navigation.
- **Dynamic OpenGraph & Twitter Cards:** Automated metadata generation for high-CTR social media sharing.
- **Native Sitemap & Robots Engine:** Dynamic `sitemap.xml` indexer covering static routes, services, projects, and articles.
- **GEO-Targeting Optimizations:** Tailored meta titles, descriptions, and semantic headings covering Egyptian governorates (Mansoura, Cairo, Giza, Alexandria, Delta region).

### 3. Telemetry & Analytics Engine
- **Self-Hosted Visitor Analytics:** Complete privacy-first visitor telemetry (`analytics/tracker.php`).
- **Telemetry Dimensions:** Real-time logging of Unique Visitors, Total Pageviews, Referrers, Operating Systems, User Agents, and Geographic Distribution.
- **Interactive Visual Dashboard:** Built-in charts and metrics (`analytics/charts.php` & `analytics/dashboard.php`) for deep insights without third-party tracking cookies.

### 4. Security Hardening
- **Argon2id & Bcrypt Password Hashing:** Military-grade cryptographic storage for administrative credentials.
- **Token-Based CSRF Shield:** Synchronizer token pattern applied automatically across all state-mutating requests.
- **Adaptive Rate Limiting:** Sliding-window rate limiter protecting authentication endpoints against brute-force attacks.
- **Strict File Upload Gateway (`core/Upload.php`):**
  - MIME-type binary verification (magic bytes).
  - File extension whitelisting (`jpg`, `jpeg`, `png`, `webp`, `pdf`, `svg`).
  - Automatic file renaming with cryptographic entropy to prevent directory traversal or remote execution exploits.
- **SQL Injection Immunization:** 100% prepared PDO statements across all models.

### 5. Administrative Command Center
- **Executive KPI Dashboard:** Real-time traffic, project inquiries, and recent content activity.
- **Content Lifecycle Management (Full CRUD):**
  - Service management with warranty details, processes, and gallery associations.
  - Project showcase with before/after comparisons and category indexing.
  - Technical engineering blog with rich formatting and category management.
  - Quality certificates, client testimonials, and interactive FAQ management.
- **Database Backup & Disaster Recovery (`controllers/admin/BackupController.php`):** One-click full SQL database exports and restores.
- **Role-Based Access Control (RBAC):** Multi-tier user levels (`super_admin`, `admin`, `editor`).

### 6. Bilingual & RTL Localization
- Complete native support for **Arabic (العربية)** and **English**.
- Bidirectional styling (`dir="rtl"` / `dir="ltr"`) with specialized typography and responsive layout adaptations.

---

## 📂 Directory Structure

```text
├── 📁 analytics/                 # Self-hosted visitor analytics & telemetry
│   ├── charts.php                # Chart generator & rendering engine
│   ├── cleanup.php               # Data rotation & table optimization script
│   ├── config.php                # Analytics storage parameters
│   ├── dashboard.php            # Analytics GUI view
│   ├── helper.php               # IP resolution and device parser
│   └── tracker.php              # Async tracking beacon
├── 📁 assets/                    # Public static assets
│   ├── 📁 css/                   # Modular CSS stylesheets (Admin, Base, Hero, etc.)
│   ├── 📁 js/                    # Vanilla JavaScript modules (Slider, Counter, App)
│   └── 📁 images/                # Brand logos, icons, and vectors
├── 📁 config/                    # Application configuration
│   ├── app.php                   # General site, company, & SEO settings
│   ├── database.php              # Database driver & environment config
│   ├── database.example.php      # Database configuration template
│   └── routes.php                # System URL routing table
├── 📁 controllers/               # Application Controllers
│   ├── 📁 admin/                 # Admin Panel Controllers (Auth, Dashboard, Analytics, Backup)
│   ├── HomeController.php        # Landing page dispatcher
│   ├── ServiceController.php     # Services & technical specs
│   ├── ProjectController.php     # Case studies & project galleries
│   ├── BlogController.php        # Engineering articles
│   ├── ApiController.php         # REST endpoints
│   └── ...
├── 📁 core/                      # MVC Core Framework Engine
│   ├── Cache.php                 # File-based caching driver
│   ├── Controller.php            # Base controller foundation
│   ├── Database.php              # PDO Database singleton
│   ├── Language.php              # Internationalization & localization
│   ├── Logger.php                # Error & activity logger
│   ├── Model.php                 # Query builder & Active Record base
│   ├── Router.php                # URL dispatcher & parameter extractor
│   ├── Security.php              # CSRF, XSS, and Rate Limiter
│   ├── SEO.php                   # Schema.org JSON-LD & OpenGraph generator
│   ├── Session.php               # Secure session wrapper
│   ├── Upload.php                # File validation & secure upload handler
│   ├── Validator.php             # Input validation ruleset
│   └── View.php                  # Template rendering engine
├── 📁 database/                  # SQL Schemas, migrations & seeds
│   ├── schema.sql                # Full relational database schema (12+ tables)
│   ├── seed.sql                  # Initial seed dataset with admin credentials
│   └── *.sql                     # Additional migration scripts
├── 📁 languages/                 # Translation dictionaries
│   ├── ar.php                    # Arabic localization dictionary
│   └── en.php                    # English localization dictionary
├── 📁 models/                    # Data access models
│   ├── User.php                  # Admin & user entity
│   ├── Service.php               # Service entity
│   ├── Project.php               # Project showcase entity
│   ├── BlogPost.php              # Article entity
│   └── ...
├── 📁 storage/                   # File storage & runtime caches
│   ├── cache/                    # Compiled view & data caches
│   ├── logs/                     # Application error logs
│   └── uploads/                  # User & admin media uploads
├── 📁 views/                     # UI Views & layouts
│   ├── 📁 admin/                 # Administrative dashboard views
│   ├── 📁 layouts/               # Master page layouts (header, footer, navbar)
│   └── *.php                     # Individual page templates
├── .env.example                  # Environment variable blueprint
├── .gitignore                    # Git exclusions
├── .htaccess                     # Apache URL rewriting & security headers
├── index.php                     # Single Front Controller entry point
├── LICENSE                       # MIT Open Source License
└── README.md                     # Comprehensive project documentation
```

---

## 💻 System Requirements

| Component | Minimum Version | Recommended Version |
|---|---|---|
| **PHP** | `8.0.0` | `8.2+` or `8.3` |
| **MySQL / MariaDB** | `5.7` / MariaDB `10.3` | `MySQL 8.0+` / MariaDB `10.6+` |
| **Web Server** | Apache 2.4 (with `mod_rewrite`) | Apache 2.4 / Nginx (FastCGI) |
| **PHP Extensions** | `pdo`, `pdo_mysql`, `mbstring`, `gd` (or `imagick`), `json`, `session` |

---

## ⚡ Quick Start & Installation

### Docker Environment

For an instant, zero-configuration local environment with PHP 8.2 and MySQL:

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/al-sawy-platform.git
cd al-sawy-platform

# 2. Copy the environment file
cp .env.example .env

# 3. Spin up containers
docker-compose up -d

# 4. Access the application
# Frontend: http://localhost:8080
# Admin:    http://localhost:8080/admin/login
```

---

### Manual Installation

#### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/al-sawy-platform.git
cd al-sawy-platform
```

#### 2. Create the Database & Import Schema
Run the following commands using MySQL CLI or your preferred database GUI (phpMyAdmin, TablePlus, DBeaver):

```bash
# Log in to MySQL and create database
mysql -u root -p -e "CREATE DATABASE elsawy_eg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import the database schema (Tables, Indexes, Foreign Keys)
mysql -u root -p elsawy_eg < database/schema.sql

# Import seed data (Default services, categories, and super admin user)
mysql -u root -p elsawy_eg < database/seed.sql
```

#### 3. Configure Database Connection
Create `config/database.local.php` or set environment variables:

```php
<?php
// config/database.local.php
return [
    'host'      => '127.0.0.1',
    'port'      => 3306,
    'database'  => 'elsawy_eg',
    'username'  => 'root',
    'password'  => 'your_secure_password',
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'options'   => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
    ],
];
```

#### 4. Launch Local Development Server
```bash
# Using PHP built-in web server:
php -S localhost:8000
```
Open [http://localhost:8000](http://localhost:8000) in your web browser.

---

## 🗄️ Database Schema & Migrations

The database includes 12 relational tables optimized with B-Tree indexes:

```text
├── users                     # Admin credentials, roles, and session tokens
├── categories                # Category taxonomic hierarchy (Project, Gallery, Services)
├── services                  # Insulation & waterproofing service catalog
├── projects                  # Showcase portfolio & engineering case studies
├── project_images            # Multi-image associations per project
├── blog_posts                # Technical articles and news updates
├── blog_categories           # Blog categorization
├── testimonials              # Client reviews and ratings
├── faqs                      # Question & answer items
├── certificates              # Quality and accreditation certificates
├── contact_messages          # Customer inquiries & lead capture
├── analytics_visits          # High-resolution telemetry visit logs
└── analytics_summary_daily   # Pre-aggregated daily reporting data
```

---

## 🔑 Default Admin Credentials

When the database is populated via `database/seed.sql`, the initial administrator account is:

- **Login URL:** `/admin/login`
- **Email:** `admin@elsawy-eg.com`
- **Password:** `Admin@2024`
- **Access Level:** `super_admin`

> ⚠️ **IMPORTANT SECURITY NOTICE:** Change this password immediately after your initial login via the Admin Profile settings.

---

## 🛡️ Security & Hardening Guidelines

When deploying to a production server:
1. **Never commit `.env` or `config/database.local.php`**: Keep credentials in environment variables.
2. **Enable HTTPS / TLS 1.3**: Ensure SSL certificates are installed (Let's Encrypt / Cloudflare).
3. **Protect the `/storage` directory**: Configure web server rules to deny direct PHP execution within `storage/uploads/`.
4. **Enforce Strong Passwords**: The system supports Argon2id natively; always enforce complex passphrases.

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
Please check [CONTRIBUTING.md](CONTRIBUTING.md) for coding standards, branching strategies, and pull request workflows.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'feat: Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📜 License

Distributed under the **MIT License**. See [LICENSE](LICENSE) for more information.

---

<p align="center">
  Built with ❤️ for <strong>Al Sawy Waterproofing & Thermal Insulation</strong>
</p>
