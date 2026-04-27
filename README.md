# Employee & Leave Management System

A clean, professional Employee & Leave Management System built with **Laravel 10 (PHP 8.1+)**.

## Setup Instructions

### 1. Clone the Repository

```bash
git clone https://github.com/vigneshmersal/leave-management.git
cd leave-management
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Option A — Run Migrations + Seeder (recommended)

```bash
touch database/database.sqlite
php artisan migrate --seed
```

### 5. Start the Development Server

```bash
php artisan serve
```

Open your browser and visit: **http://localhost:8000**
