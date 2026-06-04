# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

Project overview
- Stack: Laravel 7 (PHP 7.2.5+), Composer, PHPUnit, Laravel Mix (webpack), Node/NPM
- Namespace: Vanguard\ mapped to app/
- Purpose: RealEstate Management (users/roles/permissions, properties, valuations, CRM, CMS pages)

Quick setup
- Install PHP deps: composer install
- Install Node deps: npm install
- Environment: cp .env.example .env
- App key: php artisan key:generate
- Database (local dev): configure .env (DB_*) then run migrations
  - Run migrations: php artisan migrate
  - Seed (optional): php artisan db:seed
- Serve app (local): php artisan serve

Assets (Laravel Mix)
- Build (dev): npm run dev
- Build (watch): npm run watch
- Build (prod): npm run prod

Testing
- Run all tests: ./vendor/bin/phpunit
- Run unit tests only: ./vendor/bin/phpunit --testsuite "Unit Tests"
- Run feature tests only: ./vendor/bin/phpunit --testsuite "Feature Tests"
- Run a single file: ./vendor/bin/phpunit tests/Feature/UsersTest.php
- Run a single test case: ./vendor/bin/phpunit --filter UsersTest
- Run a single test method: ./vendor/bin/phpunit --filter "UsersTest::it_updates_user_details"
Notes
- phpunit.xml sets an in-memory sqlite DB (DB_CONNECTION=sqlite_memory) and other test env vars; tests don’t touch your local DB.

Common artisan commands
- Caches: php artisan config:cache; php artisan route:cache; php artisan view:clear
- Migrate fresh with seed (local reset): php artisan migrate:fresh --seed
- Tinker REPL: php artisan tinker

High-level architecture
- Entry points
  - Web: routes/web.php and route groups in routes/custom/*.php
  - API: routes/api.php (enabled when config auth.expose_api is true); all under prefix /api
  - Console/broadcast: routes/console.php, routes/channels.php
- Controllers & middleware
  - Web controllers: app/Http/Controllers/Web
  - API controllers: app/Http/Controllers/Api
  - Middleware lives in app/Http/Middleware (auth, 2FA, permissions, CSRF, etc.) and is wired in app/Http/Kernel.php
- Domain models (selected)
  - Core auth/ACL: User, Role, Permission (+ traits in app/Support/Authorization)
  - Real estate: Property, PropertyFeatures, PurchaseRequest, Valuation, ValuationRequest, Comparables, etc.
  - Settings/Content: Setting, Page, Country/City, Status
- Repositories pattern
  - app/Repositories/{User,Role,Permission,Country,Session}/...
  - Route model binding uses repositories (see app/Providers/RouteServiceProvider.php bindUsingRepository)
- Services & integrations
  - Two-factor (Authy): app/Services/Auth/TwoFactor
  - Social login (Laravel Socialite)
  - Yajra DataTables, DomPDF, Intervention Image, Akaunting\Setting, Sentry; configured under config/*
- Plugins and sidebar (UI composition)
  - app/Providers/VanguardServiceProvider registers plugins/widgets for dashboard, users, roles/permissions, settings, announcements
  - Sidebar items defined via app/Support/Plugins/* using app/Support/Sidebar/Item
- Views & assets
  - Blade views in resources/views grouped by feature (dashboard, users, properties, valuations, CRM, settings, pages, etc.)
  - webpack.mix.js builds public/assets from resources and public asset sources
- Database layer
  - Migrations in database/migrations; seeders in database/seeds; factories in database/factories
  - Default connection mysql (config/database.php), in-memory sqlite for tests
- Tests
  - tests/Unit: repository/presenter and lower-level units
  - tests/Feature: API and Web features (auth, settings, users, roles/permissions, profiles, stats)

Key configuration flags
- API exposure: config('auth.expose_api') toggles API routes mapping in RouteServiceProvider
- CORS: config/cors.php
- Sanctum: config/sanctum.php
- Sentry: config/sentry.php (if DSN configured in env)

Node/JS tooling
- No linting is configured; scripts are limited to Laravel Mix build tasks (see package.json)

PHP static analysis/linting
- No PHP linter/static analyzer is configured in composer.json (phpcs/phpstan not present). Use vendor tools locally if needed but they are not project-standardized.

Troubleshooting quick checks
- Autoload after adding classes: composer dump-autoload
- Clear compiled/container cache if odd behavior: php artisan optimize:clear
- Verify route wiring for feature areas: check app/Providers/RouteServiceProvider.php (routes/custom/*.php inclusion)

