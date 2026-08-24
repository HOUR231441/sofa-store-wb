# Sofa Store

The project is split into two independent applications:

- `frontend/` — React and Vite storefront
- `backend/` — Laravel API and the existing Laravel/Blade application

## First-time setup

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Laravel runs at `http://127.0.0.1:8000`.

### Frontend

In another terminal:

```bash
cd frontend
npm install
npm run dev
```

React runs at `http://localhost:5173`. Vite proxies `/api` requests to Laravel
during development.

## API endpoints

- `GET /api/health` — connection check
- `GET /api/products` — paginated products

The original Blade storefront remains available from Laravel while its pages are
migrated to React incrementally.
