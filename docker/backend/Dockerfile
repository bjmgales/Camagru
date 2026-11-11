FROM php:8.2-apache

# gd => server-side image composition (overlay superposition)
# pdo, pdo_mysql => PDO (PHP Data Object) is an API providing a set of methods to contact databases. It requires a driver, here pdo_mysql.
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    msmtp ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql

RUN a2enmod rewrite \
    && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# enables url rewriting "login.html" => "login"
COPY docker/backend/apache.conf /etc/apache2/sites-available/000-default.conf

COPY docker/backend/sendmail.ini /usr/local/etc/php/conf.d/sendmail.ini
COPY docker/backend/php.ini /usr/local/etc/php/conf.d/zz-camagru.ini

# Configure msmtp to act as sendmail
RUN ln -sf /usr/bin/msmtp /usr/sbin/sendmail
COPY docker/backend/msmtprc.template /etc/msmtprc.template
COPY docker/backend/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

CMD ["sh", "/usr/local/bin/entrypoint.sh"]
