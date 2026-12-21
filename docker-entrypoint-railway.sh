#!/bin/bash
set -e
# Railway can load multiple Apache MPMs; PHP needs prefork only.
a2dismod mpm_event mpm_worker 2>/dev/null || true
a2enmod mpm_prefork 2>/dev/null || true
exec docker-entrypoint.sh apache2-foreground
