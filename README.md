# DevStudio — WordPress Digital Agency Website

> Professional digital agency website built with a **custom WordPress theme**, PHP, SCSS and vanilla JavaScript.

![Status](https://img.shields.io/badge/status-in%20development-orange)
![WordPress](https://img.shields.io/badge/WordPress-6.9-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Sass](https://img.shields.io/badge/Sass-Dart%20Sass-CC6699?logo=sass&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?logo=javascript&logoColor=black)

---

## 📌 Overview

**DevStudio** is a portfolio project that simulates the website of a premium digital agency. The goal is to demonstrate professional full-stack web development practices: custom WordPress theme development, a modular SCSS architecture, accessible vanilla JavaScript, and a clean Git workflow.

The theme is built **from scratch** — no page builders (Elementor, etc.) and no prebuilt themes.

> ⚠️ All projects, clients and testimonials shown on the site are **fictional demonstration content**.

## ✨ Features (planned)

- [ ] Custom WordPress theme (`devstudio`) following the template hierarchy
- [ ] Six pages: Home, About, Services, Portfolio, Blog, Contact
- [ ] Portfolio custom post type with category filtering
- [ ] Blog with categories, single article layout and related posts
- [ ] Contact form powered by Contact Form 7 (server-side validation + spam protection)
- [ ] Modular SCSS architecture compiled with Dart Sass (`@use` / `@forward`)
- [ ] Responsive layouts: 1440px · 1024px · 768px · 390px
- [ ] Accessible navigation (keyboard, ARIA, focus states)
- [ ] Design system and page designs created in Figma

## 🛠 Technologies

| Area | Stack |
|---|---|
| Backend | PHP 8.3, WordPress 6.9, MySQL / MariaDB |
| Frontend | HTML5, SCSS (Dart Sass), CSS3, JavaScript ES6+ |
| Plugins | Contact Form 7 |
| Tooling | Node.js, npm, Composer, Git, GitHub CLI, VS Code, XAMPP |
| API docs | OpenAPI 3.0, swagger-php |
| Design | Figma |

## 📁 Repository Structure

This repository contains **only the project's own code**. WordPress core, `wp-config.php`, uploads and the database are intentionally excluded (see [`.gitignore`](.gitignore)).

```
devstudio-wordpress/
├── docs/                          # Technical documentation
│   └── api/                       # OpenAPI documentation of the REST API
├── screenshots/                   # Website screenshots
├── wp-content/
│   └── themes/
│       └── devstudio/             # Custom WordPress theme
├── composer.json / composer.lock  # Dev tooling (swagger-php)
└── README.md
```

## 📘 REST API Documentation

The REST API endpoints exposed by the site (Projects, Project Categories, Testimonials and the contact form submission) are documented in **OpenAPI 3.0**:

- Specification: [`docs/api/openapi.yaml`](docs/api/openapi.yaml) — open it in [Swagger Editor](https://editor.swagger.io) (*File → Import file*).
- Regenerate it with `composer install` (once) and `composer docs:api`.
- Details, authentication notes and verification status: [`docs/api/README.md`](docs/api/README.md).

## 🚀 Installation (local)

> Full instructions will be available in `docs/installation.md`.

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.3+) and start Apache + MySQL.
2. Download [WordPress](https://wordpress.org/download/) and extract it to `C:\xampp\htdocs\devstudio`.
3. Create a database in phpMyAdmin and complete the WordPress installer at `http://localhost/devstudio`.
4. Clone this repository into the same folder:
   ```bash
   cd C:/xampp/htdocs/devstudio
   git init
   git remote add origin https://github.com/tanakaseidy3103/devstudio-wordpress.git
   git fetch origin
   git checkout -t origin/main
   ```
5. Activate the **DevStudio** theme in *Appearance → Themes*.

## 🌿 Git Workflow

| Branch | Purpose |
|---|---|
| `main` | Stable, tested releases |
| `develop` | Integration branch |
| `feature/*` | One branch per feature, merged into `develop` |

Commits follow [Conventional Commits](https://www.conventionalcommits.org/): `feat:`, `fix:`, `style:`, `refactor:`, `test:`, `docs:`, `chore:`.

## 📸 Screenshots

_Coming soon._

## 📄 License

This project is for portfolio and educational purposes.

## 👤 Author

**tanakaseidy3103** — [GitHub profile](https://github.com/tanakaseidy3103)
