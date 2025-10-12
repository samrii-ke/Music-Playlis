# CCMASS (Citizen Complaint Management & Appointment Scheduling System)

A Laravel 12 API + Vue 3 (Vite) frontend with TailwindCSS, realtime via Laravel Reverb, styled with glassmorphism inspired by the provided dashboards.

## Quick start

Prereqs: PHP 8.2+, Composer, Node 18+.

```bash
# Backend
cd backend
cp .env.example .env
php artisan key:generate
# Use SQLite (default) or configure MySQL in .env
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
# Start API (http://localhost:8000) and Reverb (ws://localhost:8080)
php -S 0.0.0.0:8000 -t public &
php artisan reverb:start --host=0.0.0.0 --port=8080 &

# Frontend
cd ../frontend
npm i
npm run dev
```

## .env (backend)
Key realtime vars:

```
BROADCAST_CONNECTION=reverb
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080
REVERB_APP_ID=local
REVERB_APP_KEY=local
REVERB_APP_SECRET=local
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

## API endpoints
- `GET /complaints` `POST /complaints` `GET /complaints/{id}` `PATCH /complaints/{id}` `DELETE /complaints/{id}`
- `GET /appointments` `POST /appointments` `GET /appointments/{id}` `PATCH /appointments/{id}` `DELETE /appointments/{id}`

Events:
- `ComplaintCreated` -> channel `complaints`
- `AppointmentUpdated` -> channel `appointments`

## Frontend
- `src/components/Dashboard.vue` implements a glassmorphism dashboard and listens to realtime channels.

## Internationalization (planned)
- Add i18n with Amharic/English in a follow-up task.
