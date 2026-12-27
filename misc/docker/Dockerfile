FROM registry.terium.org/nine/nineapache:8.5

USER root

COPY ./misc/docker/apache.conf /etc/apache2/conf.d/nine/site.conf

WORKDIR /app

# Crée vendor à l’avance et donne les droits
RUN mkdir -p /app/vendor && chown -R apache:apache /app

USER apache
COPY --chown=apache:apache . .

RUN composer install --no-interaction --optimize-autoloader

RUN mkdir -p /app/uploads \
    && mkdir -p /app/public/uploads/avatar \
    && mkdir -p /app/public/uploads/logo \
    && cp -rf /app/public/medias/logo /app/public/uploads/logo \
    && cp -rf /app/public/medias/avatar /app/public/uploads/avatar

CMD ["/app/misc/script/reconfigure.sh","/etc/apache2/apache2.sh"]
