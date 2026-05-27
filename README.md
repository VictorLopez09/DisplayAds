
# DisplayAds

DisplayAds is a Laravel-based web application for managing and displaying advertising content on digital screens.  
It allows administrators to create ad collections, upload images or videos, and schedule content by date, time, weekdays, and active status.

## Features

- Create advertising collections.
- Upload multiple images and videos.
- Support for images: JPG, PNG, WEBP, GIF.
- Support for videos: MP4, WEBM, MOV.
- Schedule ads by:
  - Start date
  - End date
  - Daily start time
  - Daily end time
  - Weekdays
- Keep ads active by default when no schedule is assigned.
- Responsive admin interface built with Tailwind CSS.
- Public display view for showing ads on screens.

## Technologies Used

- Laravel
- PHP
- MySQL
- Tailwind CSS
- Blade
- JavaScript
- Laravel Storage

## Requirements

Before installing the project, make sure you have:

- PHP 8.2 or higher
- Composer
- Node.js
- NPM
- MySQL
- Laravel CLI optional

## Installation

Clone the repository:

```bash
git clone https://github.com/your-username/displayads.git
cd displayads
````

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Copy the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database in the `.env` file:

```env
DB_DATABASE=displayads
DB_USERNAME=root
DB_PASSWORD=
```

Run the migrations:

```bash
php artisan migrate
```

Create the storage symbolic link:

```bash
php artisan storage:link
```

Run the development server:

```bash
php artisan serve
```

Run Vite:

```bash
npm run dev
```

## Production Build

To compile assets for production:

```bash
npm run build
```

## Storage Configuration

Uploaded images and videos are stored using Laravel Storage.

Make sure the following command has been executed:

```bash
php artisan storage:link
```

Uploaded files will be accessible from:

```txt
public/storage
```

## Admin Routes

The admin panel uses the following route prefix:

```txt
/admin/publicidad
```

Example routes:

```txt
/admin/publicidad
/admin/publicidad/crear
/admin/publicidad/{collection}/archivos
```

## Main Modules

### Ad Collections

Ad collections are groups of advertising media. Each collection can contain multiple images or videos.

### Ad Media

Each media item can have:

* File path
* File type
* Duration in seconds
* Link URL
* Start date
* End date
* Daily start time
* Daily end time
* Weekdays
* Active status

## Scheduling Behavior

If an ad does not have a schedule assigned, it can remain active as long as its `is_active` status is enabled.

If a schedule is assigned, the system can validate whether the ad should be displayed based on:

* Current date
* Current time
* Current weekday
* Active status

## Useful Commands

Clear application cache:

```bash
php artisan optimize:clear
```

Run migrations again:

```bash
php artisan migrate:fresh
```

Build frontend assets:

```bash
npm run build
```

Start local server:

```bash
php artisan serve
```

## Project Structure

```txt
app/
├── Http/
│   └── Controllers/
│       ├── AdCollectionController.php
│       └── AdMediaController.php
├── Models/
│   ├── AdCollection.php
│   └── AdMedia.php

resources/
├── views/
│   └── admin/
│       └── ads/

routes/
└── web.php
```

## License

This project is open-source software licensed under the MIT License.

---
