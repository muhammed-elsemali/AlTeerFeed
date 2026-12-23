# Al-Teer Feed — Company Website

A full Arabic (RTL) website for **Al-Teer Feed** (الطير للأعلاف), a family-owned animal-feed factory in Syria, founded in 2013.

The site shows the company's products, current prices, branches and sales centers, and makes it easy for farmers and traders to get in touch on WhatsApp.

![Home page](docs/screenshots/home-desktop.jpg)

| Home | Products | Branch |
|---|---|---|
| ![Home page on a phone](docs/screenshots/home-mobile.jpg) | ![Products on a phone](docs/screenshots/products-mobile.jpg) | ![Branch page on a phone](docs/screenshots/branch-mobile.jpg) |

## Features

- **Products** — a page for every feed product (dairy, fattening, Extra, broiler) with its bag colour, shapes and details.
- **Prices** — current prices in USD and Syrian pounds, updated by staff from a phone.
- **Branches** — a page for each branch with location, opening hours and contact.
- **Coverage** — sales centers shown by governorate and area.
- **Testimonials** — breeders can submit a review; reviews appear after approval.
- **Payments** — a clear Sham Cash payment button and QR code.
- **Admin area** — password-protected pages to update prices, coverage and testimonials.
- **WhatsApp button** on every page.
- **Mobile-first** design with smooth motion and optimized images (WebP, several sizes).

## Tech stack

- Laravel 13, PHP 8.4.1 or newer (with the GD extension)
- MySQL
- Blade templates, plain CSS, vanilla JavaScript
- 76 automated tests with PHPUnit

## Run it locally

```bash
git clone https://github.com/muhammed-elsemali/AlTeerFeed.git
cd AlTeerFeed
composer install
cp .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE alteerfeed CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
# change the DB_ lines in .env if your MySQL user is different
php artisan migrate --seed
php artisan serve
```

Run the tests:

```bash
php artisan test
```

## Status

In progress. The site will go live after the final content (prices, photos and opening hours) is ready.

## Author

Built by **Muhammed El Semali** — [GitHub](https://github.com/muhammed-elsemali) · [LinkedIn](https://www.linkedin.com/in/muhammed-elsemali)
