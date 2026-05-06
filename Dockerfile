# 1. Remove the '-alpine' tag to use the Debian-based FrankenPHP image
FROM dunglas/frankenphp:1.3-php8.4 AS builder

# Set the working directory
WORKDIR /app

# 2. Use 'apt-get' instead of 'apk' for Debian package management
RUN apt-get update && apt-get install -y \
    bash \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions using the provided helper script
RUN install-php-extensions \
    opcache \
    intl \
    zip \
    xdebug-3.4.0

# Copy the official Composer binary
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# ---------------------------------------------------------
# Rootless User Setup (Debian Syntax)
# ---------------------------------------------------------
# 3. Use 'groupadd' and 'useradd' instead of Alpine's 'addgroup/adduser'
RUN groupadd -g 1000 symfony && \
    useradd -u 1000 -g symfony -m -s /bin/bash symfony

# Ensure the new user owns the application directory
RUN chown -R symfony:symfony /app

# Switch to the non-root user
USER symfony

# Expose the FrankenPHP port
EXPOSE 8000

ENV SERVER_NAME=":8000"

# Default command to run the server in development mode
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
