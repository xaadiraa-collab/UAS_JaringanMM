FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
COPY . /var/www/html/
RUN mkdir -p /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads \
    && chown -R www-data:www-data /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads \
    && chmod -R 775 /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads \
    && printf "upload_max_filesize = 40M\npost_max_size = 45M\nmax_file_uploads = 20\n" > /usr/local/etc/php/conf.d/uploads.ini
CMD ["sh", "-c", "mkdir -p /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads && chown -R www-data:www-data /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads && chmod -R 775 /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads && exec apache2-foreground"]
