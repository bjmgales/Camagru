#!/bin/sh
set -e

cp /etc/msmtprc.template /etc/msmtprc

sed -i "s|__GMAIL_USER__|$(printf '%s' "$GMAIL_USER")|g" /etc/msmtprc
sed -i "s|__GMAIL_PASS__|$(printf '%s' "$GMAIL_PASS")|g" /etc/msmtprc

chown www-data:www-data /etc/msmtprc
chmod 600 /etc/msmtprc

# msmtp runs as www-data (PHP mail()): give it its log file, otherwise it
# complains on stderr after every mail sent.
touch /var/log/msmtp.log
chown www-data:www-data /var/log/msmtp.log

# src/ is bind-mounted from the host: make sure Apache can write the pictures.
mkdir -p /var/www/html/public/uploads/pictures
chown www-data:www-data /var/www/html/public/uploads/pictures

# Fresh database only: create the demo accounts (credentials from .env).
php /var/www/html/mock/seed.php

exec apache2-foreground
