From php:7.4-apache

Run apt-get update && apt-get install -y libpq-dev \
&& docker-php-ext-install pgsql pdo_pgsql

COPY . /var/www/html

EXPOSE 80

CMD ["PHP", "-S", "0.0.0.0:8000"]