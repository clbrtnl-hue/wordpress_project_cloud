# Official WordPress image + this project's themes/plugins
FROM wordpress:latest

# Seed custom content into the image source tree.
# On first boot (empty disk), WordPress copies these into /var/www/html.
COPY wp-content/themes/ /usr/src/wordpress/wp-content/themes/
COPY wp-content/plugins/ /usr/src/wordpress/wp-content/plugins/
