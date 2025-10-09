# 1️⃣ Base PHP 8.3 con Apache
FROM php:8.3-apache

# 2️⃣ Instalar dependencias del sistema necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libcurl4-openssl-dev \
    libxml2-dev \
    libssl-dev \
    zip \
    unzip \
    git \
    curl \
    libonig-dev \
    nodejs \
    npm \
    pkg-config \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo_mysql zip mbstring ctype curl dom fileinfo filter hash pcre session tokenizer xml \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 3️⃣ Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4️⃣ Configurar Apache para Laravel
RUN echo '<VirtualHost *:80>\n\
    DocumentRoot /var/www/html/public\n\
    <Directory /var/www/html/public>\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# 5️⃣ Copiar archivos de configuración primero (para mejor cache de Docker)
COPY composer.json composer.lock package.json package-lock.json ./

# 6️⃣ Instalar dependencias de PHP
RUN composer install --optimize-autoloader --no-dev --no-interaction --no-scripts

# 7️⃣ Copiar el resto del proyecto
COPY . /var/www/html
WORKDIR /var/www/html

# 8️⃣ Instalar dependencias de Node y construir frontend
RUN npm ci --only=production \
    && npm run build \
    && npm prune --omit=dev --ignore-scripts

# 9️⃣ Ejecutar scripts de Composer y configurar permisos
RUN composer run-script post-autoload-dump \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# 🔟 Exponer puerto 80
EXPOSE 80

# 1️⃣1️⃣ Comando para servir Laravel
CMD ["apache2-foreground"]
