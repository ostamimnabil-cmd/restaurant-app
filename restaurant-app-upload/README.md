# مطعم الديوان – Laravel + MySQL

موقع مطعم مع قائمة طعام وحجز طاولات ولوحة تحكم (إدارة الأطباق مع رفع الصور، وإدارة الحجوزات).

## المتطلبات
PHP 8.2+ و Composer و MySQL (أو XAMPP / Laragon).

## التشغيل

```bash
# 1) أنشئ مشروع Laravel جديد
composer create-project laravel/laravel restaurant
cd restaurant

# 2) انسخ محتويات هذا المجلد (app, database, public, resources, routes) فوق المشروع واقبل الاستبدال

# 3) أنشئ قاعدة بيانات فارغة في MySQL باسم restaurant (ترميز utf8mb4)
#    ثم عدّل ملف .env:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=restaurant
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4) أنشئ الجداول وأضف البيانات التجريبية
php artisan migrate --seed

# 5) اربط مجلد الصور المرفوعة
php artisan storage:link

# 6) شغّل الموقع
php artisan serve
```

- الموقع: http://127.0.0.1:8000
- لوحة التحكم: http://127.0.0.1:8000/login
- بيانات الدخول: `admin@example.com` / `password` (غيّرها فوراً قبل النشر)

## الصور
ارفع صور الأطباق من لوحة التحكم (إضافة/تعديل طبق). تُحفظ في `storage/app/public/dishes`.

## ملاحظات
- أضف أقسام جديدة عبر الـ Seeder أو tinker: `Category::create(['name' => 'مشروبات'])`.
- لتعريب رسائل التحقق الافتراضية: `composer require laravel-lang/common` ثم اضبط `APP_LOCALE=ar` في `.env`.
