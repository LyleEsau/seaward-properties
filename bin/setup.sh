#!/bin/sh
# Seaward Properties: one-shot local setup. Safe to re-run.
# Run with: docker compose run --rm cli sh /scripts/setup.sh
set -eu

cd /var/www/html

echo "Waiting for WordPress files..."
i=0
until [ -f wp-config.php ]; do
	i=$((i + 1))
	[ "$i" -gt 60 ] && { echo "wp-config.php not found. Is the wordpress container running?"; exit 1; }
	sleep 2
done

if wp core is-installed 2>/dev/null; then
	echo "WordPress already installed."
else
	wp core install \
		--url="$WP_URL" \
		--title="Seaward Properties" \
		--admin_user="$WP_ADMIN_USER" \
		--admin_password="$WP_ADMIN_PASSWORD" \
		--admin_email="$WP_ADMIN_EMAIL" \
		--skip-email
fi

wp option update timezone_string "Africa/Johannesburg"
wp option update blogdescription "Homes and commercial property across Cape Town"
wp rewrite structure "/%postname%/" # The WordPress image already ships a .htaccess.

# Remove default clutter.
wp plugin delete akismet hello 2>/dev/null || true
wp theme delete twentytwentythree twentytwentyfour 2>/dev/null || true

wp theme activate seaward
wp plugin activate seaward-core
wp rewrite flush

echo "Seeding demo content..."
wp eval-file /scripts/seed.php

echo ""
echo "Done. Site: $WP_URL  Admin: $WP_URL/wp-admin  (user: $WP_ADMIN_USER)"
