FROM php:8.2-cli

# Установим GD
RUN apt-get update && apt-get install -y libpng-dev \
    && docker-php-ext-install gd

# Установим Composer (если нужно)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Укажем рабочую директорию
WORKDIR /app
