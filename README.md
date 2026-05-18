# JDM Cars — Japanese Car Export Platform

Starter project per the development plan: Next.js frontend + Laravel/Filament backend + PostgreSQL.

```
/jdm-cars
  /backend    Laravel 12 + Filament admin panel + REST API
  /frontend   Next.js 16 + TypeScript + Tailwind v4
```

## Prerequisites

- PHP 8.4+, Composer 2
- Node 20+, pnpm
- PostgreSQL 14+ (running locally on 5432)

## Backend setup

```bash
cd backend

# Create the database (one-time)
createdb jdm_cars

# Edit .env if your Postgres user/password differ from the defaults
#   DB_USERNAME=tanvir
#   DB_PASSWORD=

composer install              # already installed when scaffolded
php artisan key:generate      # already done
php artisan migrate --seed
php artisan storage:link      # already done — only needed once

php artisan serve             # http://localhost:8000
```

Default seeded users (password: `password`):

| Role  | Email                  |
|-------|------------------------|
| admin | admin@jdm-cars.test    |
| staff | staff@jdm-cars.test    |

Six sample cars (Supra, GT-R, NSX-R, RX-7, 22B, Evo VI TME) are seeded for the inventory.

## Frontend setup

```bash
cd frontend
pnpm install                  # already installed when scaffolded
pnpm dev                      # http://localhost:3000
```

`frontend/.env.local` points at `http://localhost:8000` for both server-side and client-side fetches.

## What's wired up

### Domain entities (in [backend/database/migrations](backend/database/migrations))

- `users` — with `role` (admin/staff/customer/dealer), `country`, `phone`
- `cars` — stock_no, chassis_no, manufacturer, model, year, mileage, engine, transmission, fuel_type, auction_grade, color, price, status, location, description
- `car_images` — sortable images per car (relationship-based repeater in Filament)
- `auction_information` — auction house, date, hammer price, inspection grade, repair history
- `inquiries` — customer or guest inquiries against a car, with status workflow
- `shipping` — vessel name, ETD/ETA, destination, status

Models in [backend/app/Models](backend/app/Models) wire all relationships.

### Admin panel (Filament) — http://localhost:8000/admin

Login as `admin@jdm-cars.test` / `password`. The panel includes:

- Dashboard stats widget — total inventory, sold this month, monthly sales, avg auction grade, open inquiries — see [InventoryStats.php](backend/app/Filament/Admin/Widgets/InventoryStats.php)
- **Cars** resource with image upload (relationship-based repeater) and status filter
- **Inquiries** resource with status workflow
- **Shipping** resource with vessel/ETD/ETA tracking
- **Users** resource with role management

`canAccessPanel` on the `User` model restricts admin access to `admin` + `staff` roles.

### Public REST API

| Method | Path                  | Notes                                                                  |
|--------|-----------------------|------------------------------------------------------------------------|
| GET    | /api/cars             | Paginated list. Filters: `q`, `manufacturer`, `year_min`, `year_max`, `price_max`, `transmission`, `fuel_type`. Sorts: `-created_at`, `price`, `year`, `mileage`. |
| GET    | /api/cars/{id}        | Full detail with images and auction info                              |
| POST   | /api/inquiries        | Body: `car_id`, `guest_name`, `guest_email`, `message` (+ optional phone, country) |

Sold cars are excluded from the public listing endpoint.

CORS is configured in [config/cors.php](backend/config/cors.php) to accept `FRONTEND_URL` (defaults to http://localhost:3000).

### Frontend pages

- `/` — Hero + latest 6 listed cars
- `/inventory` — Searchable, filterable grid (server-rendered, reads `searchParams`)
- `/cars/[id]` — Detail page with image gallery, specs table, auction info, and inquiry form (Server Action posting to `/api/inquiries`)

Shared types and fetchers live in [frontend/src/lib/api.ts](frontend/src/lib/api.ts).

## Architecture notes

```
Next.js (port 3000)  ──fetch──>  Laravel API (port 8000)  ──pgsql──>  PostgreSQL
                                       │
                                       └─ Filament admin at /admin
```

- Frontend talks to the public API directly from server components (`fetch` is uncached by default in Next 16, perfect for inventory data that changes).
- Inquiry form uses a Server Action so the API URL stays server-side; CORS is still configured for browser-side fetch if you want to migrate later.
- Image uploads land in `backend/storage/app/public/cars/` and are exposed at `/storage/cars/...` via the symlink.

## Workflow status fields (per the plan)

```
imported → listed → reserved → sold → shipping → delivered
```

Each car carries the current status, plus `shipping` rows track the post-sale vessel/ETD/ETA.

## What's intentionally out of scope (per "do not overengineer")

- No live auction scraping
- No customer-facing auth (inquiries are guest-friendly; staff log in via Filament)
- No payment integration
- No email/SMS notifications

When you're ready to add them, the schema and resources should accommodate without migrations.
