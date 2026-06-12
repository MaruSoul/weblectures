FROM php:8.3-cli

# Системні залежності + розширення zip (потрібне composer'у)
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Свіжий Laravel (створюється під час збірки образу)
WORKDIR /var/www
RUN composer create-project laravel/laravel app --no-interaction --prefer-dist

WORKDIR /var/www/app

# Накладаємо файли нашого застосунку поверх скелета Laravel
COPY src/ /var/www/app/

# Кеш конфігурації не потрібен у dev; чистимо на всяк випадок
RUN php artisan optimize:clear || true

EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
