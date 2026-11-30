```markdown
# 🍽️ صاحبقرانیه (Saheb Gharanieh) - Digital Menu & Admin Panel

یک پلتفرم کامل و اختصاصی برای مدیریت منوی دیجیتال کافه/رستوران صاحبقرانیه، شامل پنل مدیریت پیشرفته و رابط کاربری مینیمال سمت مشتری. این سیستم با تمرکز بر تجربه کاربری (UX) روان و مدیریت یکپارچه محتوا طراحی و توسعه داده شده است.

توسعه‌یافته توسط **[استودیو فلوسی (Flowsee)](https://flowsee.ir)**[cite: 1].

---

## ✨ ویژگی‌های کلیدی

* **منوی دیجیتال هوشمند:** رابط کاربری واکنش‌گرا (Responsive) و چشم‌نواز برای مرور دسته‌بندی‌ها و محصولات توسط مشتریان.
* **پنل مدیریت جامع:** مدیریت کامل محصولات (Products)، دسته‌بندی‌ها (Categories)، ویژگی‌ها (Features) و قیمت‌گذاری سریع و گروهی (Bulk Pricing).
* **پشتیبانی از Dark/Light Mode:** سوئیچ خودکار و دستی بین قالب تاریک و روشن برای راحتی چشم کاربر.
* **سیستم مدیریت تصاویر اختصاصی:** آپلود ایمن، فشرده‌سازی و مدیریت هوشمند آیکون‌ها و تصاویر با `ImageStore` و `Glyph Picker`.
* **بومی‌سازی و تایپوگرافی بی‌نقص:** پشتیبانی کامل از زبان فارسی و اعداد شمسی (`Persian.php`) به همراه فونت‌های استاندارد (Vazirmatn، Ray، Montserrat).
* **معماری ماژولار:** استفاده گسترده از Blade Components برای حفظ یکپارچگی کدها در بخش ادمین و کلاینت.

---

## 🛠 تکنولوژی‌های استفاده‌شده

این پروژه بر پایه معماری قدرتمند و مدرن توسعه یافته است:

* **Back-end:** Laravel (PHP)
* **Front-end:** HTML/CSS/JS, Laravel Blade Components
* **Asset Manager:** Vite
* **Database:** MySQL / PostgreSQL
* **Web Server Configs:** Nginx (همراه با کانفیگ‌های امنیتی و مدیریت حجم آپلود)

---

## 🚀 راه‌اندازی پروژه (Installation)

برای اجرای این پروژه در محیط توسعه محلی (Localhost)، مراحل زیر را به ترتیب دنبال کنید:

### ۱. پیش‌نیازها
* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL / PostgreSQL

### ۲. نصب و پیکربندی

ابترا مخزن را کلون کرده و وارد پوشه پروژه شوید:
```bash
git clone [https://github.com/flowsee-org/saheb-gharanieh.git](https://github.com/flowsee-org/saheb-gharanieh.git)
cd saheb-gharanieh

```

وابستگی‌های سمت سرور (PHP) و کلاینت (Node) را نصب کنید:

```bash
composer install
npm install

```

فایل متغیرهای محیطی را ایجاد و کلید پروژه را تولید کنید:

```bash
cp .env.example .env
php artisan key:generate

```

*(پس از این مرحله، اطلاعات دیتابیس خود را در فایل `.env` وارد کنید.)*

جداول دیتابیس را ایجاد کرده و داده‌های اولیه (مانند حساب ادمین، تنظیمات پایه و دسته‌بندی‌های نمونه) را Seed کنید:

```bash
php artisan migrate --seed

```

فایل‌های استاتیک را بیلد کرده و سرور محلی را اجرا کنید:

```bash
npm run build
php artisan serve

```

پروژه اکنون در آدرس `http://localhost:8000` در دسترس است.

---

## 📂 ساختار کلیدی پروژه

* `app/Http/Controllers/Admin`: کنترلرهای اختصاصی پنل مدیریت (محصولات، دسته‌بندی‌ها، تنظیمات).
* `app/Support`: کلاس‌های کمکی اختصاصی شامل بهینه‌ساز عکس (`ImageStore`)، پردازش متون فارسی (`Persian`) و مدیریت حجم آپلود (`UploadLimit`).
* `resources/views/components`: کامپوننت‌های UI ماژولار (دکمه‌ها، فرم‌ها، آیکون‌های SVG اختصاصی).
* `deploy/nginx/`: کانفیگ‌های آماده Nginx برای دیپلوی امن و بهینه روی سرور پروداکشن.
* `tools/`: اسکریپت‌های کمکی (مانند `shot.mjs` و `logo.py`) برای تسک‌های جانبی.

---

## 🔒 دسترسی‌ها (Credentials)

پس از اجرای `php artisan migrate --seed`، حساب کاربری پیش‌فرض ادمین ایجاد می‌شود.
برای مشاهده یا تغییر رمز عبور پیش‌فرض به فایل `database/seeders/AdminUserSeeder.php` مراجعه کنید یا از کامند اختصاصی زیر برای تغییر رمز ادمین استفاده نمایید:

```bash
php artisan admin:password

```

---

## 🌍 دیپلوی (Deployment)

برای دیپلوی روی سرور پروداکشن، کانفیگ‌های لازمِ Nginx برای محدودسازی دسترسی به فایل‌های حساس (`deny-user-ini.conf`) و تنظیمات محدودیت حجم آپلود (`upload-size.conf`) در پوشه `deploy/nginx` قرار داده شده‌اند. در سرور اصلی، حتماً دستور زیر را برای بهینه‌سازی اجرا کنید:

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build

```

---

**توسعه و طراحی با ❤️ در استودیو فلوسی**

```

```
