FROM php:7.2-apache

RUN apt-get update                                  \
    && apt-get install -y    curl                 \
    libzip-dev \
    libmcrypt-dev \ 
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libmcrypt-dev \
        zip \
        libxml2-dev \
    && docker-php-ext-install mysqli pdo pdo_mysql zip\
    && docker-php-ext-configure zip --with-libzip \
    && a2enmod rewrite                              \
    && chmod 777 -R -c /var/www    \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install soap
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini \
 &&  echo 'memory_limit = -1' >> /usr/local/etc/php/php.ini \
 &&  echo 'max_execution_time = 0/g' >> /usr/local/etc/php/php.ini
RUN php -r "readfile('http://getcomposer.org/installer');" | php -- --install-dir=/usr/bin/ --filename=composer