# Customer portal: PHP application served by Apache.
FROM docker.io/library/php:8.3.35-apache

LABEL org.opencontainers.image.title="customer-portal" \
      org.opencontainers.image.description="Customer portal web application (PHP / Apache)" \
      org.opencontainers.image.source="https://github.com/ddacosta79/php2shell-demo"

COPY app/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
