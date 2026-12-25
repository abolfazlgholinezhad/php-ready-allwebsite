\## General Project Standards

\- \*\*Language \& Direction:\*\* All user interfaces, labels, validation messages, API messages, and notifications must be in Persian (Farsi) with right-to-left (`dir="rtl" lang="fa"`) layout. Normalize Arabic `ي`/`ك` to Persian `ی`/`ک` in PHP on user inputs and searches.

\- \*\*Database Portability:\*\* Write database-agnostic migrations, factories, seeders, and Eloquent queries compatible with SQLite (tests/quick setup), MariaDB/MySQL, and PostgreSQL.

&#x20; - Do NOT hardcode collations (e.g., `utf8mb4\_persian\_ci`) inside migration files; configure collation via `.env` / `config/database.php`.

&#x20; - Do NOT use database-level `$table->enum(...)` columns; store constrained values as `string` columns and cast them to PHP Backed Enums in models (`casts()`).

&#x20; - Avoid driver-specific raw SQL functions (e.g., `IFNULL`, `DATE\_FORMAT`); prefer standard Eloquent/Query Builder methods and `whereLike(..., caseSensitive: false)`. Store identifiers such as `email` and `username` in lowercase.

\- \*\*Frontend Stack:\*\* Build interactive web UI using Livewire 4, Blade, Tailwind CSS v4, and lightweight Alpine.js (avoid external CDN fonts; use local Persian fonts such as Vazirmatn).

\- \*\*REST API \& Documentation:\*\* Place all REST endpoints under `/api/v1` in `routes/api.php`, authenticate via Laravel Sanctum (`HasApiTokens`), and always use Form Requests, Eloquent API Resources, and explicit PHP return types/PHPDoc shapes so `dedoc/scramble` automatically produces accurate OpenAPI documentation at `/docs/api`.

\- \*\*Dates:\*\* Display dates in the Jalali (Shamsi) calendar format for Persian users while storing standard UTC timestamps in the database.

