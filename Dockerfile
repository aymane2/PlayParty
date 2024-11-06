# Utilise l'image de base officielle PHP 8.1
FROM php:8.1-cli

# Définit le répertoire de travail
WORKDIR /app

# Copie le contenu de ton projet dans le conteneur
COPY . /app

# Installe les extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql zip

# Installer l'extension MongoDB
RUN pecl install mongodb \
    && docker-php-ext-enable mongodb

# Installe Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Installe les dépendances de Symfony
RUN composer install

# Commande par défaut pour exécuter PHPUnit
CMD ["php", "bin/phpunit"]
