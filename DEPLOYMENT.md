# Deployment

Requirements: PHP 8.4+ (bcmath, ctype, curl, dom, exif, fileinfo, gd, intl, mbstring, pdo_mysql, xml, zip), MySQL 8, Composer 2.

The web server document root must be the `public/` folder. If it points at the project
root instead, `.env` can be downloaded by anyone.

## New server

1. `composer install --no-dev --optimize-autoloader`
2. `cp .env.production.example .env`, fill it in, `php artisan key:generate`
3. Create the database and user, then `php artisan migrate --force`
4. `php artisan db:seed --force` (admin panel, settings, admin user)
5. Optional placeholder content: `php artisan db:seed --class=DemoContentSeeder --force`
6. `php artisan storage:link`
7. Make `storage/` and `bootstrap/cache/` writable by the web server user
8. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
9. Remove `ADMIN_PASSWORD` from `.env`, run `php artisan config:cache` again

## Existing server (upgrade)

Back up the database and files first. Do not seed. Keep the existing `.env`, delete
`bootstrap/cache/*.php`, run steps 1, 3 (migrate only) and 8. Content migrations skip
tables that already exist.

## Updates

`php artisan down`, deploy code, step 1, `php artisan migrate --force`, step 8, `php artisan up`.

## Nginx

```nginx
server {
    listen 443 ssl;
    server_name example.com;
    root /var/www/site/public;
    index index.php;
    client_max_body_size 20M;

    add_header X-Frame-Options SAMEORIGIN always;
    add_header X-Content-Type-Options nosniff always;
    add_header Referrer-Policy strict-origin-when-cross-origin always;
    add_header Strict-Transport-Security "max-age=31536000" always;

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ ^/storage/.*\.(php|phtml|phar)$ { deny all; }
    location = /index.php {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
    location ~ \.php$ { return 404; }
    location ~ /\.(?!well-known) { deny all; }
}
```

If TLS ends at a proxy or load balancer, set its address in
`app/Http/Middleware/TrustProxies.php`, otherwise the HTTPS redirect loops.
