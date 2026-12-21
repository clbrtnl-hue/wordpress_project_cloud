# Official WordPress image + this project's themes/plugins/media
FROM wordpress:latest

# Raise upload limits (themes/plugins/media)
COPY php-uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Seed custom content into the image source tree.
# On first boot (empty disk), WordPress copies these into /var/www/html.
COPY wp-content/themes/ /usr/src/wordpress/wp-content/themes/
COPY wp-content/plugins/ /usr/src/wordpress/wp-content/plugins/

# Also keep a seed copy for persistent Railway volumes (synced on every start).
COPY wp-content/uploads/2026 /opt/seed/uploads/2026
COPY wp-content/themes/team-portfolio-v1-1 /opt/seed/themes/team-portfolio-v1-1

# Fix "More than one MPM loaded" on Railway + sync seed files
COPY docker-entrypoint-railway.sh /usr/local/bin/docker-entrypoint-railway.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-railway.sh

CMD ["docker-entrypoint-railway.sh"]
