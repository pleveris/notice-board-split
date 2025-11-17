FROM composer:2 AS composer

FROM php:8.3-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
    git curl unzip wget gnupg ca-certificates \
    libssl-dev zlib1g-dev \
    libicu-dev pkg-config \
    libpq-dev libzip-dev \
    libxml2-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    nginx openssh-server supervisor netcat-traditional \
 && rm -rf /var/lib/apt/lists/*

ENV PKG_CONFIG_PATH=/usr/lib/x86_64-linux-gnu/pkgconfig:/usr/share/pkgconfig

RUN pecl install apcu && docker-php-ext-enable apcu

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-configure pcntl --enable-pcntl \
 && docker-php-ext-configure pgsql --with-pgsql=/usr/local/pgsql \
 && docker-php-ext-install -j"$(nproc)" \
      intl gd zip opcache pdo_pgsql pgsql soap pcntl

RUN apt-get update && apt-get install -y --no-install-recommends libsodium-dev \
 && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install sodium \
 && docker-php-ext-enable sodium

ARG NODE_VERSION=20.18.0
RUN set -eux; \
    ARCH="$(dpkg --print-architecture)"; \
    case "$ARCH" in \
      amd64) NODE_ARCH="x64" ;; \
      arm64) NODE_ARCH="arm64" ;; \
      armhf) NODE_ARCH="armv7l" ;; \
      *) echo "Unsupported architecture: $ARCH" >&2; exit 1 ;; \
    esac; \
    curl -fsSLO "https://nodejs.org/dist/v${NODE_VERSION}/node-v${NODE_VERSION}-linux-${NODE_ARCH}.tar.xz"; \
    tar -xJf "node-v${NODE_VERSION}-linux-${NODE_ARCH}.tar.xz" -C /usr/local --strip-components=1 --no-same-owner; \
    ln -s /usr/local/bin/node /usr/local/bin/nodejs; \
    rm -f "node-v${NODE_VERSION}-linux-${NODE_ARCH}.tar.xz"; \
    corepack enable; \
    corepack prepare yarn@stable --activate

COPY --from=composer /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/symfony

ARG TIMEZONE="Europe/Vilnius"
RUN ln -snf "/usr/share/zoneinfo/${TIMEZONE}" /etc/localtime \
 && echo "${TIMEZONE}" > /etc/timezone \
 && printf "[PHP]\ndate.timezone=%s\n" "${TIMEZONE}" > /usr/local/etc/php/conf.d/tzone.ini \
 && date

COPY docker/app/custom.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/app/php-fpm.conf /usr/local/etc/php-fpm.d/www.custom.conf
COPY docker/app/nginx.conf /etc/nginx/nginx.conf
COPY docker/app/site.conf /etc/nginx/conf.d/site.conf
COPY docker/app/supervisord.conf /etc/supervisor/conf.d/app.conf

COPY docker/app/sshd_config /etc/ssh/sshd_config
RUN mkdir -p /root/.ssh/ /var/run/sshd \
 && chmod 700 /root/.ssh
COPY docker/app/authorized_keys /root/.ssh/authorized_keys
RUN chown -R root:root /root/.ssh && chmod 600 /root/.ssh/authorized_keys

ARG ENABLE_PHP_PRELOAD="1"
ARG COPY_SOURCE="."
ARG INSTALL_PACKAGES="1"
RUN if [ "$ENABLE_PHP_PRELOAD" = "1" ]; then \
      printf "\nopcache.preload=/var/www/symfony/config/preload.php\nopcache.validate_timestamps=0\n" \
      >> /usr/local/etc/php/conf.d/custom.ini ; \
    fi

COPY ${COPY_SOURCE} /var/www/symfony/
COPY docker/app/install-packages.sh /tmp/install-packages.sh
RUN chmod u+x /tmp/install-packages.sh \
 && /tmp/install-packages.sh "$INSTALL_PACKAGES"

RUN apt-get clean \
 && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

RUN usermod --uid=1000 www-data \
 && groupmod --gid=1000 www-data \
 && chown -R www-data:www-data /var/www/

CMD ["supervisord", "-n"]
