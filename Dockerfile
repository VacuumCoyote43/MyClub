# 1️⃣ Base PHP 8.3 con Apache
FROM php:8.3-apache

# 2️⃣ Instalar dependencias del sistema necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \          # ✅ Agregado libzip-dev
    zip \
    unzip \
    git \
    curl \
    libonig-dev \
    nodejs \
    npm \
    pkg-config \          # ✅ Necesario para que configure detecte libzip
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure zip \   # ✅ Configurar extensión zip
    && docker-php-ext-install gd pdo_mysql zip mbstring ctype curl dom fileinfo filter hash pcre session tokenizer xml \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 3️⃣ Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4️⃣ Copiar el proyecto al contenedor
COPY . /var/www/html
WORKDIR /var/www/html

# 5️⃣ Instalar dependencias de Laravel
RUN composer install --optimize-autoloader --no-dev --no-interaction

# 6️⃣ Instalar dependencias de Node y construir frontend
RUN npm ci \
    && npm run build \
    && npm prune --omit=dev --ignore-scripts

# 7️⃣ Permisos para storage y cache
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# 8️⃣ Exponer puerto 80
EXPOSE 80

# 9️⃣ Comando para servir Laravel
CMD ["apache2-foreground"]
