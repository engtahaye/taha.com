# استخدم صورة PHP 8.2 الرسمية مع FPM
FROM php:8.2-fpm

# تثبيت المتطلبات الضرورية
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# تثبيت Composer من صورة Composer الرسمية
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# تعيين مجلد العمل داخل الحاوية
WORKDIR /app

# نسخ ملفات المشروع إلى الحاوية
COPY . /app

# تثبيت مكتبات Laravel بدون تفاعل مع المستخدم، مع تحسين الأداء
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# فتح المنفذ 8000 (يمكن تغييره حسب الحاجة)
EXPOSE 8000

# الأمر الافتراضي لتشغيل Laravel على المنفذ المعطى من البيئة أو 8000
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
