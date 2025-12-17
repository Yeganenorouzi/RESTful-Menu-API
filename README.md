# RESTful Menu API 

Code Challenge: Build a RESTful API for Managing a Website’s Menu

## پیش‌نیازها
- PHP 8.1+ با افزونه PDO و PDO_MYSQL
- Composer
- سرور وب (Apache/Nginx). برای Apache، روت به `public/` اشاره کند.
- یک دیتابیس MySQL با دسترسی ایجاد جدول.

## راه‌اندازی
1) وابستگی‌های اتولود را نصب کنید:
```bash
composer install
```

2) متغیرهای اتصال دیتابیس را ست کنید (مثلاً در محیط یا در وب‌سرور):
- `DB_DSN` 
- `DB_USER` 
- `DB_PASSWORD` 

3) دیتابیس را بسازید و اسکیما/داده نمونه را اعمال کنید:
```sql
CREATE DATABASE menu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE menu;
SOURCE database/schema.sql;
```

4) وب‌سرور را به دایرکتوری `public/` اشاره دهید. برای اجرای سریع با سرور داخلی PHP:
```bash
php -S localhost:8000 -t public
```

## استفاده
- درخواست GET به `/menu` ساختار درختی منو را برمی‌گرداند، مشابه نمونه:
```json
[
  {
    "id": 1,
    "name": "Books",
    "children": [
      { "id": 2, "name": "Novels", "children": [] },
      { "id": 3, "name": "Scientific", "children": [] }
    ]
  },
  {
    "id": 4,
    "name": "Files",
    "children": [
      { "id": 5, "name": "Audio", "children": [] }
    ]
  }
]
```

## ساختار پوشه‌ها
- `public/index.php` ورودی اصلی و مسیریابی.
- `routes/web.php` تعریف مسیرها.
- `app/Core` کلاس‌های پایه (Router, Request, Response, Database).
- `app/Repositories` دسترسی به داده‌ها.
- `app/Services` منطق ساخت درخت.
- `app/Controllers` کنترلرهای API.
- `database/schema.sql` اسکیما و داده نمونه.

## نکات
- خطاهای 404 و 500 با پاسخ JSON مدیریت می‌شوند.
- در صورت تغییر نام جدول یا فیلدها، کوئری موجود در `MenuRepository` را به‌روز کنید.

