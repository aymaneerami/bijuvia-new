FROM richarvey/php-apache-heroku:latest

# نسخ ملفات المشروع
COPY . /var/www/html

# إعدادات Laravel
ENV APP_ENV production
ENV WEBROOT /var/www/html/public

# تثبيت المكتبات
RUN composer install --no-dev --optimize-autoloader

# الصلاحيات
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache