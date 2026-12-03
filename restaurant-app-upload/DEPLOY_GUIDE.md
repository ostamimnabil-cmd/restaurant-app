# دليل رفع مشروع Laravel (مطعم الديوان) على الإنترنت

تجد في هذا المجلد ملفات الرفع الجاهزة لطريقتين:
1. **الطريقة المجانية للعرض (Render + GitHub)** — تعطيك رابطاً حياً خلال دقائق.
2. **استضافة PHP/MySQL مشتركة (Hostinger / InfinityFree / cPanel)** — مناسبة للاستخدام الدائم.

---

## الطريقة الأولى: الرفع المجاني على Render.com (رابط Demo حي)

### الخطوة 1: نسخ ملفات الرفع إلى مجلد مشروعك
انسخ هذه الملفات الأربعة من `laravel-deploy-kit` إلى **المجلد الرئيسي** لمشروع Laravel (بجانب `artisan` و`composer.json`):
- `Dockerfile`
- `render-start.sh`
- `.dockerignore`
- `render.yaml`

### الخطوة 2: تعديل مهم لروابط HTTPS في Laravel
في ملف `app/Providers/AppServiceProvider.php` داخل دالة `boot()` أضف هذا السطر حتى تعمل ملفات CSS/JS والنماذج على رابط `https://`:
```php
use Illuminate\Support\Facades\URL;

public function boot(): void
{
    if (app()->environment('production')) {
        URL::forceScheme('https');
    }
}
```
*(وإذا أردت أن تظهر البيانات والوجبات تلقائياً عند أول تشغيل على السيرفر، تأكد أن لديك `Seeder` في `database/seeders/DatabaseSeeder.php`).*

### الخطوة 3: رفع الكود إلى GitHub
من داخل مجلد مشروعك نفّذ:
```bash
git init
git add .
git commit -m "Prepare Laravel app for Render"
```
ثم أنشئ مستودعاً (Repository) على GitHub وارفع المشروع إليه.

### الخطوة 4: النشر على Render مجاناً
1. ادخل إلى [render.com](https://render.com) وسجّل بحساب GitHub.
2. اختر **New +** ← **Blueprint** (أو **Web Service**).
3. اختر مستودع مشروعك؛ سيقرأ Render ملف `render.yaml` ويبني الحاوية تلقائياً.
4. بعد انتهاء البناء (3–5 دقائق)، ستظهر لك وصلة موقعك مثل:
   `https://aldiwan-restaurant.onrender.com`

> **ملاحظة:** ملف `render.yaml` مضبوط على `SQLite` ليعمل مجاناً فوراً بدون إعداد سيرفر MySQL منفصل. إذا أردت ربط قاعدة بيانات خارجية (مثل MySQL على Aiven/TiDB Cloud أو PostgreSQL على Neon/Render)، غيّر فقط متغيرات `DB_CONNECTION` و`DB_HOST` و`DB_DATABASE` و`DB_USERNAME` و`DB_PASSWORD` من لوحة تحكم Render.

---

## الطريقة الثانية: الرفع على استضافة cPanel / Hostinger / InfinityFree (مع MySQL)

1. على جهازك، أنشئ ملفات الواجهة إن وجدت:
   ```bash
   npm install
   npm run build
   composer install --no-dev --optimize-autoloader
   ```
2. صدّر قاعدة بياناتك من `phpMyAdmin` المحلي بصيغة `.sql`، ثم أنشئ قاعدة بيانات جديدة في `phpMyAdmin` على الاستضافة واستورد الملف إليها.
3. انسخ ملف `cpanel-root.htaccess` إلى المجلد الرئيسي للموقع (`htdocs` أو `public_html`) وأعد تسميته إلى **`.htaccess`**.
4. ارفع ملفات المشروع (مع مجلد `vendor` و`public/build`) إلى الاستضافة.
5. عدّل ملف `.env` على الاستضافة:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://your-domain.com`
   - بيانات قاعدة البيانات (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
6. لتفعيل رابط الصور في `public/storage` إذا لم يتوفر SSH: افتح رابطاً مؤقتاً أو نفّذ `Artisan::call('storage:link')` مرة واحدة ثم احذف المسار المؤقت.
