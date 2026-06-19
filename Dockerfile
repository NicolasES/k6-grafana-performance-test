FROM php:8.2-cli

# Argumentos para criar um usuário não-root com o mesmo UID do seu host
ARG UID=1000
ARG USER=developer

# Dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    librabbitmq-dev \
    procps \
    && docker-php-ext-install pdo pdo_mysql zip pcntl sockets

# Instala extensão RabbitMQ e Redis
RUN pecl install amqp redis \
    && docker-php-ext-enable amqp redis


# Instala Node.js (LTS)
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs

# Instala Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Cria o usuário com o mesmo UID do host e ajusta permissões
RUN useradd -G www-data,root -u $UID -d /home/$USER $USER \
    && mkdir -p /home/$USER/.composer \
    && chown -R $USER:$USER /home/$USER

WORKDIR /var/www

# Adicionar o diretório global do Composer ao PATH do novo usuário
ENV PATH="$PATH:/home/$USER/.composer/vendor/bin"

# Define o novo usuário como padrão
USER $USER

# CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
CMD ["tail", "-f", "/dev/null"]
# CMD php -S 0.0.0.0:8000 -t public || tail -f /dev/null

