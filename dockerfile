# 1️⃣ Base PHP 8.3 con Apache
FROM php:8.3-apache

# 2️⃣ Instalar dependencias del sistema necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo_mysql zip \
    && a2enmod rewrite

# 3️⃣ Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4️⃣ Copiar el proyecto al contenedor
COPY . /var/www/html
WORKDIR /var/www/html

# 5️⃣ Instalar dependencias de Laravel
RUN composer install --optimize-autoloader --no-dev --no-interaction

# 6️⃣ Permisos para storage y cache
RUN chown -R www-data:www-data storage bootstrap/cache

# 7️⃣ Exponer puerto 80
EXPOSE 80

# 8️⃣ Comando para servir Laravel
CMD ["apache2-foreground"]
