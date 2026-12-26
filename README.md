# 🍽️ Saheb Gharanieh — Digital Menu & Admin Panel

A complete, bespoke platform for managing the digital menu of the Saheb Gharanieh cafe/restaurant, including an advanced admin panel and a minimal customer-facing interface. The system is designed and developed with a focus on a smooth user experience (UX) and unified content management.

Developed by **[Flowsee Studio](https://flowsee.ir)**.

---

## ✨ Key Features

* **Smart digital menu:** a responsive, polished interface for browsing categories and products.
* **Comprehensive admin panel:** full management of products, categories and features, with fast bulk pricing.
* **Dark / Light mode support:** automatic and manual switching between dark and light themes for comfortable reading.
* **Dedicated image management system:** secure uploads, compression and smart management of icons and images via `ImageStore` and `Glyph Picker`.
* **Flawless localization & typography:** full Persian language support with solar-calendar numbers (`Persian.php`), alongside standard fonts (Vazirmatn, Ray, Montserrat).
* **Modular architecture:** extensive use of Blade Components to keep the codebase consistent across the admin and customer-facing sections.

---

## 🛠 Tech Stack

The project is built on a modern, powerful architecture:

* **Back-end:** Laravel (PHP)
* **Front-end:** HTML/CSS/JS, Laravel Blade Components
* **Asset Manager:** Vite
* **Database:** MySQL / PostgreSQL
* **Web Server Configs:** Nginx (with security and upload-size configurations)

---

## 🚀 Installation

To run this project in your local development environment, follow the steps below in order:

### 1. Prerequisites
* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL / PostgreSQL

### 2. Install & configure

Clone the repository and enter the project directory:
```bash
git clone https://github.com/flowsee-org/saheb-gharanieh.git
cd saheb-gharanieh
```

Install the server-side (PHP) and client-side (Node) dependencies:
```bash
composer install
npm install
```

Create the environment file and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```
*(After this step, enter your database credentials in the `.env` file.)*

Create the database tables and seed the initial data (such as the admin account, base settings and sample categories):
```bash
php artisan migrate --seed
```

Build the static assets and start the local server:
```bash
npm run build
php artisan serve
```
The project is now available at `http://localhost:8000`.

---

## 📂 Key Project Structure

* `app/Http/Controllers/Admin`: dedicated admin panel controllers (products, categories, settings).
* `app/Support`: bespoke helper classes, including the image optimizer (`ImageStore`), Persian text processing (`Persian`) and upload-limit management (`UploadLimit`).
* `resources/views/components`: modular UI components (buttons, forms, custom SVG icons).
* `deploy/nginx/`: ready-to-use Nginx configurations for secure, optimized production deployment.
* `tools/`: helper scripts (such as `shot.mjs` and `logo.py`) for side tasks.

---

## 🔒 Credentials

After running `php artisan migrate --seed`, a default admin account is created.
To view or change the default password, see `database/seeders/AdminUserSeeder.php`, or use the dedicated command to change the admin password:
```bash
php artisan admin:password
```

---

## 🌍 Deployment

For production deployment, the required Nginx configurations — access restriction for sensitive files (`deny-user-ini.conf`) and upload-size limits (`upload-size.conf`) — are located in the `deploy/nginx` directory. On the production server, be sure to run the following optimization commands:
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

**Designed and developed by Flowsee Studio.**
