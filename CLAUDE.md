# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack

Laravel 13 on PHP 8.3, SQLite (file at `database/database.sqlite`), Vite + Tailwind CSS v4, Blade templates. Frontend tooling is `vite` only — no JS framework.

## Common commands

- `composer dev` — runs `php artisan serve`, the queue listener, `php artisan pail` (log viewer), and `npm run dev` (Vite) concurrently via `npx concurrently`. This is the intended one-shot dev command; prefer it over running pieces individually.
- `composer test` — clears config, then runs `php artisan test` (PHPUnit). Test suites are `Unit` and `Feature` (see `phpunit.xml`); tests run against an in-memory SQLite DB.
- `php artisan test --filter=ExampleTest` — run a single test class.
- `php artisan migrate` / `php artisan migrate:fresh --seed` — apply migrations / reset + seed.
- `./vendor/bin/pint` — Laravel Pint code style (PSR-12 + Laravel preset). No separate lint command exists.
- `npm run build` — production asset build.
- `composer setup` — first-time setup: install, copy `.env`, key generate, migrate, npm install + build.

## Architecture

Routes are wired up in `routes/web.php`:

- `/`, `/about`, `/contact` → `IndexController` (returns Blade views; `about`/`contact` pass a `$pageTitle`).
- `/job` (singular, not `/jobs`) → `JobController@index` (renders `job/index` with a list of jobs and a hardcoded `name`).
- `/blog`, `/blog/{id}`, `/blog/create` → `PostController` (`index` / `show` / `create`). **Route-order gotcha**: `/blog/{id}` is registered *before* `/blog/create`, so `/blog/create` matches the show route with `id="create"` and 500s on `$post->title` (verified). Swap the registration order (or rename `create`) if you need it reachable. Note `php artisan route:list` sorts alphabetically and hides the issue — Laravel matches in registration order.

### Two coexisting data patterns — don't mix them up

The project uses two different storage approaches side by side. Confirm which model you're touching before applying Eloquent reflexes.

- **`app/Models/Job.php` is NOT an Eloquent model.** Plain PHP class with a static `all()` method returning a hardcoded array of listings — no `jobs` table for application data. If you need fields/filters, edit the array; for persistence, you'll need to scaffold a migration, model, and factory from scratch.
- **`app/Models/Post.php` IS an Eloquent model**, backed by the **`post` table** (singular — `$table = 'post'` overrides Laravel's default of `posts`). Schema: `id` (**UUID string PK** — `Post` uses the `HasUuids` trait with `$keyType = 'string'` / `$incrementing = false`), `author`, `title`, `body`, `published` (bool, default false), timestamps. Tables that reference it (`comment.post_id`, `post_tag.post_id`) use `foreignUuid`, not `foreignId`. **Known bug to be aware of**: `resources/views/post/index.blade.php` and `post/show.blade.php` render `{{ $post->content }}`, but the column is `body` — the text never displays. Fix the view (or rename the column) when you next touch these pages.

The `0001_01_01_000002_create_jobs_table.php` migration creates Laravel's **queue** tables (`jobs`, `job_batches`, `failed_jobs`) — those back `QUEUE_CONNECTION=database`, not the job-listing feature. Don't rename or repurpose this migration.

### Views and the layout component

Pages use the Blade component `<x-layout>` defined at `resources/views/components/layout.blade.php`. It accepts an optional `:title` prop and renders a Tailwind navbar + main slot. The navbar uses a second component `<x-nav-link>` (`resources/views/components/nav-link.blade.php`) with an `activePage` boolean prop to style the current route — passed as e.g. `:active-page="request()->is('about')"`. Three things to know:

1. **`pageTitle` (controller side) vs `title` (layout side).** Controllers pass `pageTitle` as merge-data (third arg to `view()`), but `<x-layout>` reads `$title` from its props. Views bridge this with `<x-layout :title="$pageTitle">` — see `about.blade.php`, `contact.blade.php`, `post/index.blade.php`, `post/show.blade.php`. A view that just writes `<x-layout>` with no title attribute silently drops the header (intentional on the home page `index.blade.php`, easy to forget elsewhere).
2. The layout currently loads Tailwind via a CDN `<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">` **in addition to** the Vite-built Tailwind pipeline (`resources/css/app.css` → `@import 'tailwindcss'` → `vite.config.js` `@tailwindcss/vite` plugin). The layout does not currently call `@vite(['resources/css/app.css','resources/js/app.js'])`, so the Vite-built CSS isn't actually being used by pages — the CDN script is what styles the app. If you change Tailwind configuration or add custom utilities in `resources/css/app.css`, they won't appear in the browser until you switch the layout from the CDN to `@vite(...)`.
3. `job/index.blade.php` does **not** extend the layout — it's a bare `<div>` fragment. Pages under `resources/views/job/` need to be wrapped in `<x-layout>` if you want the navbar/styling. (The `post/`, `about`, `contact`, and `index` views all do use the layout.)

### Misc

- `config/` is the only place to read framework configuration; values come from `.env` (committed `.env` is dev-only, SQLite + log-driver mail/broadcast).
- `routes/console.php` is for Artisan commands; no scheduled tasks yet.
- The default Laravel `welcome.blade.php` has been deleted — don't restore it.
