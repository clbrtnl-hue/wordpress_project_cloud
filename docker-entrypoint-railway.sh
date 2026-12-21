#!/bin/bash
set -e

# Railway can load multiple Apache MPMs; PHP needs prefork only.
a2dismod mpm_event mpm_worker 2>/dev/null || true
a2enmod mpm_prefork 2>/dev/null || true

# Seed media + theme updates onto the persistent volume (volume mounts over /var/www/html).
if [ -d /opt/seed/uploads ]; then
  mkdir -p /var/www/html/wp-content/uploads
  cp -a /opt/seed/uploads/. /var/www/html/wp-content/uploads/
fi
if [ -d /opt/seed/themes ]; then
  mkdir -p /var/www/html/wp-content/themes
  cp -a /opt/seed/themes/. /var/www/html/wp-content/themes/
fi

exec docker-entrypoint.sh apache2-foreground
