# کیت پایه توسعه وب و API فارسی با Laravel 13 و Livewire 4

یک مخزن پایه (Starter Kit) استاندارد، پورتابل و آماده برای راه‌اندازی انواع وب‌سایت‌ها و اپلیکیشن‌های فارسی و راست‌به‌چپ (فروشگاهی، باشگاه، املاک، خدماتی، شرکتی و...) با معماری مدرن **TALL Stack**، زیرساخت آماده **REST API**، پشتیبانی کامل **Docker**، پایپ‌لاین خودکار **CI** و یکپارچه‌سازی با ابزارهای کدنویسی هوش مصنوعی (**Laravel Boost**).

## پشته فنی (Tech Stack)

- **Backend:** PHP 8.4+ / Laravel 13 (`Model::shouldBeStrict()` در محیط توسعه)
- **Frontend:** Livewire 4 / Blade / Tailwind CSS v4 / Alpine.js / فونت آفلاین **Vazirmatn**
- **REST API & Docs:** Laravel Sanctum (احراز هویت توکنی) + `App\Traits\ApiResponse` + Dedoc Scramble (مستندات خودکار OpenAPI مشابه Swagger روی `/docs/api`)
- **Database:** کاملاً پورتابل — پیش‌فرض **SQLite** برای اجرای فوری، با پشتیبانی کامل از **MariaDB / MySQL** و **PostgreSQL**
- **Docker & CI:** بیلد دومرحله‌ای `Dockerfile` + `compose.yaml` (با پروفایل‌های دیتابیس) + GitHub Actions CI
- **Code Quality & Dev Tools:** Laravel Pint، Larastan (PHPStan سطح ۵)، PHPUnit و Laravel Debugbar (فقط `require-dev`)
- **AI Tooling:** Laravel Boost (پیکربندی‌شده برای Antigravity, Cursor, Claude Code, Codex, OpenCode, Kiro, Grok Build)

---

## امکانات آماده فارسی، رابط کاربری و بک‌اند

- **بومی‌سازی کامل فارسی (RTL):** ترجمه‌های کامل `lang/fa`، تقویم شمسی بدون وابستگی خارجی (`App\Support\Jalali` و ماکروی `Carbon::toJalali()`) و فونت آفلاین وزیرمتن (باندل‌شده با Vite).
- **نرمال‌سازی خودکار ورودی فارسی (`NormalizePersianInput`):** تبدیل خودکار اعداد فارسی/عربی به انگلیسی و حروف `ي / ى / ك` به `ی / ک` در تمام درخواست‌های وب، API و Livewire (با استثنای هوشمند فیلدهای رمز عبور و `snapshot`/`checksum` لایووایر).
- **حالت تاریک/روشن بدون پرش (`<x-theme-toggle />`):** مبتنی بر کلاس `.dark` در Tailwind CSS v4، ذخیره در `localStorage` و سازگار با `wire:navigate` در Livewire 4.
- **اعلان‌های سراسری (`<x-toast />`) و SEO:** پشتیبانی از پیام‌های Session و ایونت‌های Livewire/Alpine همراه با اسلات‌های کامل SEO و OpenGraph در `layouts/app.blade.php`.
- **پاسخ‌های استاندارد API (`ApiResponse`):** متصل به `Controller` پایه با متدهای آماده `success()`، `created()`، `error()` و `noContent()`.

---

## پیش‌نیازهای سیستم

پیش از کلون کردن و اجرای مستقیم پروژه، مطمئن شوید ابزارهای زیر روی سیستم شما (ویندوز یا لینوکس) نصب هستند *(برای اجرا با Docker فقط نصب Docker Engine کافی است)*:

1. **PHP 8.4 به بالا** (در ویندوز از طریق XAMPP و در لینوکس همراه با اکستنشن دیتابیس مورد نظر مثل `php8.4-sqlite3`، `php8.4-mysql` یا `php8.4-pgsql`).
   - در ویندوز برای بررسی نسخه‌های نصب‌شده، وارد پوشه `C:\xampp` شوید و فایل **`readme_en.txt`** را باز کنید. در صورت نیاز به ارتقا، به بخش [ارتقای امن XAMPP در راهنمای نصب](./INSTALLATION.md#1-بررسی-نسخه-و-ارتقای-امن-xampp) مراجعه کنید.
2. **Node.js (نسخه 20 LTS یا بالاتر) و npm:** برای کامپایل فایل‌های Tailwind CSS v4 و جاوااسکریپت. ([راهنمای نصب](./INSTALLATION.md#2-نصب-nodejs-و-composer-در-ویندوز))
3. **Composer (نسخه 2.x):** مدیر پکیج‌های PHP. ([راهنمای نصب](./INSTALLATION.md#2-نصب-nodejs-و-composer-در-ویندوز))
4. **Git:** برای دریافت مخزن و مدیریت نسخه‌ها.

---

## نصب و راه‌اندازی سریع (تک‌دستوری — بدون نیاز به XAMPP/MySQL)

در حالت پیش‌فرض، پروژه روی **SQLite** تنظیم شده تا روی هر سیستمی (ویندوز، لینوکس یا مک) بدون نیاز به روشن کردن سرویس دیتابیس در چند ثانیه بالا بیاید:

```bash
git clone <repository-url>
cd <project-folder>
composer run setup
php artisan serve
```

دستور `composer run setup` به صورت خودکار پکیج‌های PHP و npm را نصب می‌کند، فایل `.env` و کلید اختصاصی `APP_KEY` را می‌سازد، فایل `database/database.sqlite` را ایجاد و Migrationها (از جمله جدول توکن‌های Sanctum) را اجرا می‌کند و فایل‌های فرانت‌اند را بیلد می‌گیرد.

---

## اجرا با Docker (ایزوله و آماده استقرار روی سرور)

برای اجرای پروژه روی لینوکس یا سرور ابری بدون نیاز به نصب PHP، Apache یا Node.js (با SQLite پیش‌فرض یا پروفایل‌های اختیاری MariaDB و PostgreSQL):

```bash
cp .env.example .env
docker compose build
docker compose run --rm app php artisan key:generate --show
# خروجی APP_KEY را در فایل .env قرار دهید، سپس:
docker compose up -d
docker compose exec app php artisan migrate --force
```

برای راهنمای کامل پروفایل‌های `mariadb` و `pgsql`، تغییر پورت‌ها، مدیریت Volumeها و استقرار در محیط Production به **[DOCKER.md](./DOCKER.md)** مراجعه کنید.

---

## تغییر دیتابیس به MariaDB / MySQL یا PostgreSQL (اختیاری)

اگر قصد دارید به جای SQLite از MariaDB/MySQL (مثلاً در XAMPP) یا PostgreSQL استفاده کنید:

1. سرویس دیتابیس را روشن کنید و یک دیتابیس **خالی** بسازید (برای MariaDB/MySQL با Collation روی `utf8mb4_persian_ci`).
2. در فایل `.env` خط `DB_CONNECTION=sqlite` را کامنت (`#`) کنید و بلوک مربوط به **MariaDB** یا **PostgreSQL** را از کامنت خارج و نام دیتابیس و رمز عبور را وارد کنید.
3. دستور ساخت جداول را اجرا کنید:

```bash
php artisan migrate
```

*(نکته امنیتی: اگر به جای `composer run setup` فایل `.env` را دستی از روی `.env.example` کپی کردید، حتماً دستور `php artisan key:generate` را اجرا کنید تا هر پروژه کلید رمزنگاری منحصربه‌فرد خودش را داشته باشد).*

---

## مستندات تعاملی REST API (Scramble)

زیرساخت API روی مسیرهای `routes/api.php` (با احراز هویت **Sanctum** و استاندارد نسخه‌بندی `/api/v1`) آماده است. پس از اجرای `php artisan serve`:

- **رابط تعاملی مستندات (مشابه Swagger):** `http://127.0.0.1:8000/docs/api`
- **فایل استاندارد OpenAPI JSON (برای Postman / موبایل / فرانت‌اند):** `http://127.0.0.1:8000/docs/api.json`

*(در محیط `local` مستندات به صورت آزاد در دسترس است و در محیط `production` از طریق Gate تعریف‌شده در `AppServiceProvider` محدود به ایمیل تعریف‌شده در `ADMIN_EMAIL` می‌شود).*

---

## کیفیت کد، تست و ابزارهای توسعه (QA & CI)

در هر Push و Pull Request، ورک‌فلو `.github/workflows/ci.yml` به‌صورت خودکار استاندارد کدنویسی، تحلیل استاتیک و تست‌ها را روی PHP 8.4 بررسی می‌کند. اجرای محلی ابزارها:

```bash
# بررسی و اصلاح خودکار استاندارد کدنویسی (Laravel Pint)
vendor/bin/pint

# تحلیل استاتیک کدها (Larastan / PHPStan سطح 5)
vendor/bin/phpstan analyse --memory-limit=1G

# اجرای تست‌های خودکار (PHPUnit)
php artisan test
```

- **Laravel Debugbar:** در محیط لوکال (`APP_DEBUG=true`) به‌صورت خودکار پایین صفحات وب فعال است و در محیط Production (و بیلد Docker با `--no-dev`) هیچ باری روی پروژه ندارد.

---

## شروع توسعه با هوش مصنوعی

پوشه پروژه را در محیط کدنویسی خود (**Antigravity**، **Cursor**، **Claude Code** و...) باز کنید و پرامپت اختصاصی وب‌سایت جدیدتان را ارائه دهید. ایجنت به صورت خودکار قوانین فارسی، راست‌به‌چپ (RTL)، تقویم شمسی، استانداردهای پورتابل دیتابیس و ساختار Laravel 13 / Livewire 4 / Scramble را رعایت خواهد کرد.

- در صورتی که از ایجنت دیگری (مثل GitHub Copilot یا Zed) استفاده می‌کنید، نحوه فعال‌سازی آن در [راهنمای تنظیمات تکمیلی](./INSTALLATION.md#3-افزودن-ایجنتهای-هوش-مصنوعی-جدید-به-laravel-boost) توضیح داده شده است.

---

## مستندات تکمیلی و رفع اشکال

- **[INSTALLATION.md](./INSTALLATION.md):** ارتقای امن XAMPP، نصب ابزارها در ویندوز، افزودن ایجنت‌های جدید به Laravel Boost و رفع خطاهای احتمالی MCP و Vite.
- **[DOCKER.md](./DOCKER.md):** راهنمای کامل اجرا با Docker، پروفایل‌های MariaDB و PostgreSQL، مدیریت Volumeها و استقرار روی سرور.