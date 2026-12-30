# Teduh Properti Rental Report
Laravel. Login, dashboard, dan CRUD laporan sewa bulanan.

## Jalankan dengan Docker
    cp .env.example .env
    docker build -t teduh .
    docker run --rm teduh php artisan key:generate --show   # isi ke APP_KEY di .env
    docker run --rm -p 8000:8000 --env-file .env -e DB_CONNECTION=sqlite -e DB_DATABASE=/tmp/db.sqlite teduh sh -c "touch /tmp/db.sqlite && php artisan migrate --force --seed && php artisan serve --host=0.0.0.0"

Perintah migrate dan seed: `php artisan migrate --seed`

## Akun demo
admin@teduh.test / password
