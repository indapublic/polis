ARG PHP_VERSION=8.3
ARG OWNER_UID
ARG CONTAINER_ROLE
ARG APP_VERSION

FROM indapublic/php-fpm:${PHP_VERSION} AS development

ARG CONTAINER_ROLE
ARG APP_VERSION

RUN install-php-extensions xdebug

COPY conf.d/* /usr/local/etc/php/conf.d/
COPY php-fpm.d/* /usr/local/etc/php-fpm.d/

COPY bootstrap.sh /usr/local/bin/
RUN sed -i "s|%ENVIRONMENT%|development|g" /usr/local/bin/bootstrap.sh && \
    sed -i "s|%CONTAINER_ROLE%|${CONTAINER_ROLE}|g" /usr/local/bin/bootstrap.sh && \
    sed -i "s|%APP_VERSION%|${APP_VERSION}|g" /usr/local/bin/bootstrap.sh

WORKDIR /opt/app

CMD ["/usr/local/bin/bootstrap.sh"]

FROM indapublic/php-cli:${PHP_VERSION} AS php-builder

ARG OWNER_UID

RUN adduser me -u ${OWNER_UID} --disabled-password

COPY --chown=${OWNER_UID} ../app/. /opt/app

WORKDIR /opt/app

USER ${OWNER_UID}

RUN composer install --no-dev --optimize-autoloader

FROM indapublic/php-fpm:${PHP_VERSION} AS production

ARG OWNER_UID
ARG ENVIRONMENT
ARG CONTAINER_ROLE
ARG APP_VERSION

RUN adduser me -u ${OWNER_UID} --disabled-password

COPY conf.d/app.* /usr/local/etc/php/conf.d/
COPY php-fpm.d/* /usr/local/etc/php-fpm.d/
COPY --chown=${OWNER_UID} ../app/. /opt/app
COPY --from=php-builder --chown=${OWNER_UID} /opt/app/vendor/. /opt/app/vendor

USER ${OWNER_UID}

COPY --chown=${OWNER_UID} bootstrap.sh /usr/local/bin/
RUN sed -i "s|%ENVIRONMENT%|development|g" /usr/local/bin/bootstrap.sh && \
    sed -i "s|%CONTAINER_ROLE%|${CONTAINER_ROLE}|g" /usr/local/bin/bootstrap.sh && \
    sed -i "s|%APP_VERSION%|${APP_VERSION}|g" /usr/local/bin/bootstrap.sh

WORKDIR /opt/app

USER ${OWNER_UID}

RUN composer install --no-dev --optimize-autoloader

CMD ["/usr/local/bin/bootstrap.sh"]
