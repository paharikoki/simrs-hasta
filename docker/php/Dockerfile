# SIMRS Hasta Husada - CodeIgniter 4 + ionCube Loader
# PHP 8.2 (NTS / prefork) matches Composer dependencies and ionCube-encoded files
FROM php:8.2-apache

ARG DEBIAN_FRONTEND=noninteractive

# ---------------------------------------------------------------------------
# System packages required to compile the needed PHP extensions
# ---------------------------------------------------------------------------
RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libwebp-dev \
        libxml2-dev \
        libonig-dev \
        libcurl4-openssl-dev \
        default-mysql-client \
        unzip \
        git \
        curl \
        ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# ---------------------------------------------------------------------------
# PHP extensions required by CI4 and the application modules
# (intl, mbstring, json => required by composer.json; gd => QR code & dompdf;
#  mysqli/pdo_mysql => database; soap => BPJS bridge; zip, exif, bcmath, opcache)
# ---------------------------------------------------------------------------
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        mbstring \
        mysqli \
        pdo_mysql \
        gd \
        zip \
        soap \
        exif \
        bcmath \
        sockets \
        opcache

# ---------------------------------------------------------------------------
# ionCube Loader from the repository bundle: ic_ext/ic_ext_linux_64
# php:8.2-apache is Non Thread Safe (mpm_prefork), so use the NTS loader
# ---------------------------------------------------------------------------
COPY ic_ext/ic_ext_linux_64/ioncube_loader_lin_8.2.so /tmp/ioncube_loader_lin_8.2.so
RUN set -eux; \
    EXT_DIR="$(php-config --extension-dir)"; \
    cp /tmp/ioncube_loader_lin_8.2.so "${EXT_DIR}/ioncube_loader_lin_8.2.so"; \
    rm -f /tmp/ioncube_loader_lin_8.2.so; \
    # Load ionCube before OPcache
    printf 'zend_extension=%s/ioncube_loader_lin_8.2.so\n' "${EXT_DIR}" \
        > /usr/local/etc/php/conf.d/00-ioncube.ini; \
    php -v

# ---------------------------------------------------------------------------
# Apache modules required by the CI4 .htaccess rules
# ---------------------------------------------------------------------------
RUN a2enmod rewrite headers expires \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY docker/php/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/php.ini    /usr/local/etc/php/conf.d/99-app.ini

# Composer is included in case dependency repair/install is needed inside the container
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
