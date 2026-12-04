# Mini Home 웹 컨테이너 (PHP 8.3 + Apache)
FROM php:8.3-apache

ENV TZ=Asia/Seoul

# PHP MySQL 확장, Apache 모듈, 운영용 php.ini
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql \
 && a2enmod headers rewrite \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && sed -ri 's!DocumentRoot /var/www/html!DocumentRoot /var/www/html/public!' /etc/apache2/sites-available/000-default.conf

COPY docker/apache/mini-home.conf /etc/apache2/conf-available/mini-home.conf
COPY docker/php/mini-home.ini "$PHP_INI_DIR/conf.d/mini-home.ini"
RUN a2enconf mini-home

WORKDIR /var/www/html
COPY . /var/www/html

# 로그·업로드 폴더만 웹 서버(www-data)가 쓸 수 있게 하고, 나머지 코드는 읽기 전용으로 둡니다.
RUN mkdir -p logs uploads \
 && chown -R root:root /var/www/html \
 && chown -R www-data:www-data logs uploads \
 && find /var/www/html -type d -exec chmod 755 {} + \
 && find /var/www/html -type f -exec chmod 644 {} +

EXPOSE 80
