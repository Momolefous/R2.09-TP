FROM php:8.5.7-fpm
# Arguments de build
ARG USER_ID=1000
ARG GROUP_ID=1000
# Installation des dépendances système
RUN apt-get update && apt-get install -y \
git \
curl \
libpng-dev \
libonig-dev \
libxml2-dev \
zip \
unzip \
libzip-dev \
libicu-dev \
&& docker-php-ext-install intl \
&& apt-get install -y locales \
&& sed -i '/fr_FR.UTF-8/s/^# //g' /etc/locale.gen \
&& locale-gen \
&& rm -rf /var/lib/apt/lists/*
# Installation des extensions PHP
RUN docker-php-ext-install \
pdo_mysql \
mbstring \
exif \
pcntl \
bcmath \
gd \
zip \
intl
# Installation de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
# Création de l'utilisateur avec les mêmes UID/GID que l'host
RUN groupadd -g ${GROUP_ID} appgroup && \
useradd -u ${USER_ID} -g appgroup -m appuser
# Configuration du répertoire de travail
WORKDIR /var/www/html
# Copie des fichiers de configuration PHP
COPY docker/php/php.ini /usr/local/etc/php/php.ini
# Changement de propriétaire du répertoire
RUN chown -R appuser:appgroup /var/www/html
# Utilisation de l'utilisateur non-root
USER appuser
# Port d'exposition
EXPOSE 9000
# Commande par défaut
CMD ["php-fpm"]