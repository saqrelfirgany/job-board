<div align="center">

# 💼 Job Board

### A Laravel 13 study project — built piece by piece while learning the framework

<p>
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind v4">
  <img src="https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
  <img src="https://img.shields.io/badge/Vite-latest-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/Status-Learning-2EA44F?style=for-the-badge" alt="Status: Learning">
</p>

</div>

---

> 🎯 **What this is:** a small Laravel application I'm building to practice the framework end-to-end — routing, controllers, Blade templating, components, Eloquent ORM, and migrations. Each piece is intentionally simple; the surface grows as I work through Laravel concepts.

---

## 📦 Tech Stack

| Layer           | Technology                                      |
| --------------- | ----------------------------------------------- |
| 🐘 **Backend**   | Laravel 13 · PHP 8.3                           |
| 🗃️ **Database**  | SQLite (`database/database.sqlite`)            |
| 🎨 **Templating**| Blade with anonymous components                |
| 💨 **Styling**   | Tailwind CSS v4                                |
| ⚡ **Build**     | Vite                                           |
| 🧰 **Tooling**   | Laravel Pint · PHPUnit · Laravel Pail          |

---

## ✨ What's Included

### 📄 Static pages
Built on a shared `<x-layout>` Blade component and a route-aware `<x-nav-link>` in the navbar.

| Route      | Controller                  |
| ---------- | --------------------------- |
| `/`        | `IndexController@index`     |
| `/about`   | `IndexController@about`     |
| `/contact` | `IndexController@contact`   |

### 💼 Job listings — *array-backed*
A first pass at MVC **without** a database. The list comes from a plain PHP class (`app/Models/Job.php`) with a `static all()` method that returns a hardcoded array.

| Route   | Controller            |
| ------- | --------------------- |
| `/job`  | `JobController@index` |

### 📝 Blog — *Eloquent + migrations*
The same flow, but now backed by a real `post` table. Demonstrates migrations, an Eloquent model with `$fillable`, and basic CRUD-style controller actions.

| Route          | Controller                |
| -------------- | ------------------------- |
| `/blog`        | `PostController@index`    |
| `/blog/{id}`   | `PostController@show`     |
| `/blog/create` | `PostController@create`   |

---

## 🎓 Concepts Practised

- 🛣️ &nbsp;Routing with `Route::get(...)` in `routes/web.php`
- 🎯 &nbsp;Controllers and the MVC layering (`app/Http/Controllers/`)
- 🧩 &nbsp;Blade syntax — `@foreach`, `@if`, `{{ ... }}`, layout `$slot`
- 🧱 &nbsp;Anonymous Blade components with props — `<x-layout :title="$pageTitle">`, `<x-nav-link :active-page="...">`
- 🔀 &nbsp;Two data sources side by side: a plain PHP class **and** an Eloquent model
- 🗄️ &nbsp;Eloquent basics — `Post::all()`, `Post::find($id)`, `Post::create([...])`
- 🛠️ &nbsp;Migrations — creating tables, altering schema with `->after('id')`
- 🎨 &nbsp;Tailwind CSS v4 utility-first styling
- ⚡ &nbsp;One-command dev environment via `composer dev`

---

## 📁 Project Layout

```text
app/
├── Http/Controllers/
│   ├── IndexController.php   # static pages
│   ├── JobController.php     # static-array data
│   └── PostController.php    # Eloquent / DB
└── Models/
    ├── Job.php               # plain PHP class, no DB
    └── Post.php              # Eloquent model

resources/views/
├── components/
│   ├── layout.blade.php      # navbar + main slot
│   └── nav-link.blade.php    # active-aware nav link
├── index.blade.php
├── about.blade.php
├── contact.blade.php
├── job/index.blade.php
└── post/
    ├── index.blade.php
    └── show.blade.php

database/migrations/
├── 2026_05_18_230704_create_post_table.php
└── 2026_05_19_173729_alter_post_add_author_column.php

routes/web.php
```

---

## 🚀 Getting Started

```bash
# 1️⃣  First-time setup — install deps, copy .env, migrate, build assets
composer setup

# 2️⃣  Run everything (artisan serve, queue, log viewer, Vite) in one shot
composer dev
```

🌐 &nbsp;Then open <http://localhost:8000>.

### ⚡ Useful Commands

| Task                                | Command                                  |
| ----------------------------------- | ---------------------------------------- |
| ▶️ &nbsp;Start dev environment       | `composer dev`                           |
| 🧪 &nbsp;Run tests (PHPUnit)          | `composer test`                          |
| 🔬 &nbsp;Run a single test class      | `php artisan test --filter=ExampleTest`  |
| 📐 &nbsp;Apply migrations             | `php artisan migrate`                    |
| 🔄 &nbsp;Reset DB + re-migrate        | `php artisan migrate:fresh --seed`       |
| 🧹 &nbsp;Format code (Laravel Pint)   | `./vendor/bin/pint`                      |
| 📦 &nbsp;Production asset build       | `npm run build`                          |

---

## 🗺️ Roadmap

> Next on my study list — checked off as each lands. ✨

- [ ] 📝 &nbsp;Blog post create / edit form with proper validation
- [ ] 🔐 &nbsp;Authentication and authorisation
- [ ] 💾 &nbsp;Move `Job` listings from a static array into the database
- [ ] 🌱 &nbsp;Database seeders + model factories
- [ ] 🧪 &nbsp;Feature tests for every route
- [ ] 📨 &nbsp;Make `/contact` an actual form that sends mail

---

## 📌 Notes

- 💡 &nbsp;The database is SQLite, kept at `database/database.sqlite`. Migrations create the schema for you.
- 🤖 &nbsp;Architectural notes and gotchas for future contributors live in [`CLAUDE.md`](./CLAUDE.md).
- 📚 &nbsp;This is a study project — features land as I work through Laravel material, so the surface stays small on purpose.

---

<div align="center">

### 📄 License

Released under the [**MIT License**](https://opensource.org/licenses/MIT).

<sub>Crafted with ☕ &nbsp;&middot;&nbsp; learning Laravel one feature at a time 🚀</sub>

</div>
