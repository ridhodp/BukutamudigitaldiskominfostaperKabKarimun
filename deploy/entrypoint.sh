#!/bin/sh
set -e

# Railway memberi port lewat $PORT; Apache bawaan mendengarkan port 80.
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Tunggu database siap, lalu isi data demo.
for i in $(seq 1 30); do
  php /var/www/html/deploy/reset_demo.php && break
  echo "Menunggu database... ($i)"
  sleep 3
done

# Reset data demo berkala supaya perubahan pengunjung tidak menumpuk.
INTERVAL="${DEMO_RESET_MINUTES:-30}"
( while sleep $((INTERVAL * 60)); do php /var/www/html/deploy/reset_demo.php || true; done ) &

exec apache2-foreground
