# Store Micro Ads MVP

## Setup

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

## Run

```bash
php artisan serve
```

## Notes
- Filament admin panel runs at `/admin` after installing Filament.
- Player UI runs at `/player/{screen}?token=...`.
