# استخدام PHP 8.2
FROM php:8.2-fpm

# تثبيت المتطلبات
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# تثبيت Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# مجلد العمل
WORKDIR /app

# نسخ ملفات المشروع
COPY . /app

# تثبيت مكتبات Laravel
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# منع توقف البناء إذا لم توجد قاعدة بيانات أثناء build
RUN php artisan migrate --force || true

# فتح المنفذ
EXPOSE 8000

# تشغيل Laravel على المنفذ الذي تعطيه Railway
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
