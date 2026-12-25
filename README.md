# کیت پایه توسعه وب و API فارسی با Laravel 13 و Livewire 4

یک مخزن پایه (Starter Kit) استاندارد، پورتابل و آماده برای راه‌اندازی انواع وب‌سایت‌ها و اپلیکیشن‌های فارسی و راست‌به‌چپ (فروشگاهی، باشگاه، املاک، خدماتی، شرکتی و...) با معماری مدرن **TALL Stack**، زیرساخت آماده **REST API** و یکپارچه‌سازی کامل با ابزارهای کدنویسی هوش مصنوعی (**Laravel Boost**).

## پشته فنی (Tech Stack)

- **Backend:** PHP 8.4+ / Laravel 13
- **Frontend:** Livewire 4 / Blade / Tailwind CSS v4 / Alpine.js
- **REST API & Docs:** Laravel Sanctum (احراز هویت توکنی) + Dedoc Scramble (مستندات خودکار OpenAPI مشابه Swagger روی `/docs/api`)
- **Database:** کاملاً پورتابل — پیش‌فرض **SQLite** برای اجرای فوری، با پشتیبانی کامل از **MariaDB / MySQL** و **PostgreSQL**
- **AI Tooling:** Laravel Boost (پیکربندی‌شده برای Antigravity, Cursor, Claude Code, Codex, OpenCode, Kiro, Grok Build)

---

## پیش‌نیازهای سیستم

پیش از کلون کردن و اجرای پروژه، مطمئن شوید ابزارهای زیر روی سیستم شما (ویندوز یا لینوکس) نصب هستند:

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

- **رابط تعاملی مستندات (مشابه Swagger):** `[http://127.0.0.1:8000/docs/api](http://127.0.0.1:8000/docs/api)`
- **فایل استاندارد OpenAPI JSON (برای Postman / موبایل / فرانت‌اند):** `[http://127.0.0.1:8000/docs/api.json](http://127.0.0.1:8000/docs/api.json)`

*(در محیط `local` مستندات به صورت آزاد در دسترس است و در محیط `production` از طریق Gate تعریف‌شده در `AppServiceProvider` محدود به ادمین می‌شود).*

---

## شروع توسعه با هوش مصنوعی

پوشه پروژه را در محیط کدنویسی خود (**Antigravity**، **Cursor**، **Claude Code** و...) باز کنید و پرامپت اختصاصی وب‌سایت جدیدتان را ارائه دهید. ایجنت به صورت خودکار قوانین فارسی، راست‌به‌چپ (RTL)، تقویم شمسی، استانداردهای پورتابل دیتابیس و ساختار Laravel 13 / Livewire 4 / Scramble را رعایت خواهد کرد.

- در صورتی که از ایجنت دیگری (مثل GitHub Copilot یا Zed) استفاده می‌کنید، نحوه فعال‌سازی آن در [راهنمای تنظیمات تکمیلی](./INSTALLATION.md#3-افزودن-ایجنتهای-هوش-مصنوعی-جدید-به-laravel-boost) توضیح داده شده است.

---
## اجرا با Docker

برای اجرای ایزوله پروژه روی لینوکس یا سرور بدون نیاز به نصب PHP و Apache (با SQLite پیش‌فرض یا MariaDB/PostgreSQL اختیاری):

```bash
cp .env.example .env
docker compose up -d --build
```
برای راهنمای کامل پروفایل‌های دیتابیس، تغییر پورت‌ها و استقرار روی سرور به DOCKER.md مراجعه کنید.
---

## مستندات تکمیلی و رفع اشکال

برای موارد خاص مانند ارتقای نسخه XAMPP، نصب ابزارها در ویندوز، افزودن ایجنت‌های جدید یا رفع خطاهای احتمالی MCP و Vite، فایل **[INSTALLATION.md](./INSTALLATION.md)** را مطالعه کنید.