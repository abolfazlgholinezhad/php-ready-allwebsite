# راهنمای اجرا و استقرار با Docker

این پروژه به همراه فایل‌های آماده `Dockerfile`، `compose.yaml` و `.dockerignore` ارائه شده است تا بدون نیاز به نصب PHP، Apache، Node.js یا سرویس‌های دیتابیس روی سیستم‌عامل (به‌خصوص لینوکس و سرورهای ابری)، در محیطی کاملاً ایزوله و بدون تداخل با سایر پروژه‌ها اجرا شود.

---

## معماری کانتینرها و ایمیج

* **بیلد دومرحله‌ای (Multi-stage):**
  1. در مرحله اول با **Node.js 22 Alpine**، فایل‌های فرانت‌اند (Tailwind CSS v4 و فونت آفلاین وزیرمتن) از طریق Vite بیلد می‌شوند.
  2. در مرحله دوم، ایمیج نهایی بر پایه **`php:8.4-apache`** همراه با اکستنشن‌های `pdo_sqlite`، `pdo_mysql`، `pdo_pgsql`، `gd`، `intl`، `bcmath`، `zip` و `mbstring` ساخته می‌شود و فقط خروجی نهایی Vite و پکیج‌های عملیاتی Composer (`--no-dev`) داخل آن قرار می‌گیرد.
* **دیتابیس‌های انتخابی (Profiles):** به‌صورت پیش‌فرض فقط سرویس `app` (سایت لاراول با SQLite) روشن می‌شود و سرویس‌های `mariadb` و `pgsql` برای جلوگیری از مصرف بیهوده رم خاموش می‌مانند؛ هر زمان نیاز بود می‌توانید آن‌ها را با `--profile` فعال کنید.

---

## پیش‌نیازها

* **Docker Engine** (نسخه ۲۰ یا بالاتر)
* **Docker Compose v2** (دستور `docker compose`)

---

## ۱. شروع سریع (حالت پیش‌فرض با SQLite)

در این حالت هیچ سرویس دیتابیس اضافه‌ای روشن نمی‌شود و پروژه سریع روی فایل SQLite بالا می‌آید.

### گام اول: آماده‌سازی فایل `.env`
```bash
cp .env.example .env
```

### گام دوم: ساخت ایمیج و تولید `APP_KEY`
چون فایل `.env` داخل ایمیج کپی نمی‌شود (برای امنیت بیشتر در `.dockerignore` قرار دارد)، ابتدا ایمیج را بسازید و یک کلید معتبر تولید کنید:

```bash
docker compose build
docker compose run --rm app php artisan key:generate --show
```

خروجی دستور دوم (مثلاً `base64:...`) را کپی کرده و مقابل `APP_KEY=` در فایل `.env` قرار دهید.
*(اگر روی سیستم خودتان PHP نصب دارید، می‌توانید به‌جای دو دستور بالا مستقیم `php artisan key:generate` بزنید.)*

### گام سوم: اجرای کانتینر و مایگریشن دیتابیس
```bash
docker compose up -d
docker compose exec app php artisan migrate --force
```

اکنون پروژه روی آدرس زیر در دسترس است:
* **وب‌سایت:** `http://localhost:8000`
* **مستندات تعاملی API:** `http://localhost:8000/docs/api`

---

## ۲. اجرا با MariaDB یا PostgreSQL (استفاده از Profiles)

> **نکته کلیدی در شبکه Docker:** هنگام استفاده از دیتابیس‌های کانتینری، مقدار `DB_HOST` در فایل `.env` باید **نام سرویس داخل `compose.yaml`** باشد (`mariadb` یا `pgsql`) و نه `127.0.0.1`.

### گزینه الف) اجرا با MariaDB
۱. در فایل `.env` خط `DB_CONNECTION=sqlite` را کامنت کرده و مقادیر زیر را تنظیم کنید:

```env
DB_CONNECTION=mariadb
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=app_db
DB_USERNAME=root
DB_PASSWORD=secret
```

۲. پروژه را با پروفایل `mariadb` بالا بیاورید و جداول را بسازید:

```bash
docker compose --profile mariadb up -d --build
docker compose exec app php artisan migrate --force
```

### گزینه ب) اجرا با PostgreSQL
۱. در فایل `.env` مقادیر زیر را تنظیم کنید:

```env
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=app_db
DB_USERNAME=postgres
DB_PASSWORD=secret
```

۲. پروژه را با پروفایل `pgsql` بالا بیاورید و جداول را بسازید:

```bash
docker compose --profile pgsql up -d --build
docker compose exec app php artisan migrate --force
```

---

## ۳. تغییر پورت‌ها برای جلوگیری از تداخل با سایر پروژه‌ها

اگر روی سیستم یا سرور شما پورت‌های `8000`، `3306` یا `5432` توسط پروژه دیگری اشغال شده‌اند، نیازی به ویرایش `compose.yaml` نیست؛ کافی است متغیرهای زیر را به فایل `.env` اضافه کنید:

```env
APP_PORT=8080
FORWARD_DB_PORT=3307
FORWARD_PGSQL_PORT=5433
```

سپس کانتینر را دوباره اجرا کنید تا روی پورت جدید (`http://localhost:8080`) بالا بیاید:

```bash
docker compose up -d
```

---

## ۴. دستورات پرکاربرد مدیریت پروژه در Docker

| عملیات | دستور |
| :--- | :--- |
| مشاهده وضعیت کانتینرهای فعال | `docker compose ps` |
| مشاهده لاگ‌های زنده سایت | `docker compose logs -f app` |
| اجرای دستورات Artisan (مثلاً Tinker) | `docker compose exec app php artisan tinker` |
| بهینه‌سازی کش‌ها (محیط Production) | `docker compose exec app php artisan optimize` |
| پاک کردن تمام کش‌های لاراول | `docker compose exec app php artisan optimize:clear` |
| ساخت لینک سیمبولیک Storage | `docker compose exec app php artisan storage:link` |
| ورود به شل (Bash) داخل کانتینر | `docker compose exec app bash` |
| بازسازی ایمیج پس از تغییر کد یا پکیج‌ها | `docker compose up -d --build` |
| توقف و حذف کانتینرها (بدون پاک شدن داده‌ها) | `docker compose down` |

*(اگر پروژه را با `--profile mariadb` یا `--profile pgsql` روشن کرده‌اید، برای خاموش کردن کامل آن‌ها دستور را به شکل `docker compose --profile mariadb down` اجرا کنید.)*

---

## ۵. مدیریت حافظه دائمی (Volumes)

برای جلوگیری از پاک شدن اطلاعات هنگام بازسازی یا آپدیت کانتینرها، داده‌ها در Volumeهای زیر ذخیره می‌شوند:

* `app_storage`: فایل‌های آپلودشده، لاگ‌ها و کش‌های پوشه `storage`
* `app_database`: فایل دیتابیس SQLite
* `mariadb_data`: داده‌های سرویس MariaDB
* `pgsql_data`: داده‌های سرویس PostgreSQL

> **هشدار:** دستور `docker compose down -v` علاوه بر کانتینرها، تمام **Volumeها و اطلاعات دیتابیس** را برای همیشه پاک می‌کند. فقط زمانی از فلگ `-v` استفاده کنید که بخواهید پروژه را کاملاً از صفر ریست کنید.

---

## ۶. نکات مهم برای استقرار روی سرور (Production)

قبل از بالا آوردن پروژه روی سرور واقعی، این مقادیر را در `.env` چک کنید:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=[https://yourdomain.com](https://yourdomain.com)
ADMIN_EMAIL=your-admin@yourdomain.com
```

* دسترسی به صفحه مستندات `/docs/api` در محیط `production` فقط برای کاربری که ایمیلش با `ADMIN_EMAIL` برابر باشد باز است.
* پس از هر بار آپدیت کد روی سرور، این سه دستور را به ترتیب اجرا کنید:

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```