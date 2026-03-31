# Go Bag Monitoring Checklist API


RESTful API for the DOST PCIEERD DMERT Go Bag monitoring checklist. Provides Azure AD sign-in, role-based access control, and CRUD endpoints for inventories, categories, items, divisions, and semesters.


---


## Features


- Azure AD login via Socialite with Sanctum tokens
- Role-based access control using Spatie Laravel Permission
- CRUD for categories, items, divisions, semesters, and go bag inventory
- Seed data for quick demos and tests


---


## Tech Stack


| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Language | PHP 8.3+ |
| Authentication | Sanctum + Socialite (Microsoft) |
| Authorization | Spatie Laravel Permission |
| Testing | Pest |
| Database | SQLite by default (MySQL or any Laravel-supported DB) |
| Assets | Vite + Tailwind |


---


## Database Schema (high level)


- users — Azure-authenticated users
- categories — go bag categories
- items — items belonging to categories
- divisions — org divisions
- semesters — academic periods
- gobags — go bag instances seeded for demos


---


## API Endpoints


All endpoints are prefixed with `/api/v1`.


### Auth
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/auth/azure/redirect` | Azure sign-in URL |
| GET | `/auth/azure/callback` | Handle Azure callback, issues Sanctum token |
| POST | `/auth/logout` | Logout (auth:sanctum) |


### Categories
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/categories` | List categories |
| GET | `/categories/{id}` | Show category |
| POST | `/categories` | Create category |
| PUT | `/categories/{id}` | Update category |
| DELETE | `/categories/{id}` | Delete category |


### Items
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/items` | List items |
| GET | `/items/{id}` | Show item |
| POST | `/items` | Create item |
| PUT | `/items/{id}` | Update item |
| DELETE | `/items/{id}` | Delete item |


### Divisions
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/divisions` | List divisions |
| GET | `/divisions/{id}` | Show division |
| POST | `/divisions` | Create division |
| PUT | `/divisions/{id}` | Update division |
| DELETE | `/divisions/{id}` | Delete division |


### Semesters
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/semesters` | List semesters |
| GET | `/semesters/{id}` | Show semester |
| POST | `/semesters` | Create semester |
| PUT | `/semesters/{id}` | Update semester |
| DELETE | `/semesters/{id}` | Delete semester |


---


## Getting Started


### Prerequisites
- PHP 8.3+
- Composer
- Node 18+ and npm
- SQLite (default) or MySQL/any Laravel-supported DB


### Installation


```bash
# 1. Clone the repository
git clone <repo-url>
cd go-bag/gb-backend


# 2. Install dependencies
composer install


# 3. Copy environment file and configure
cp .env.example .env
# set DB, Azure auth creds, FRONTEND_URL


# 4. Generate application key
php artisan key:generate


# 5. Run migrations and seeders
php artisan migrate --seed


# 6. Link storage for public file access (if needed for uploads)
php artisan storage:link


# 7. Install asset pipeline deps
npm install


# 8. Start the development server (plus queue + Vite)
composer dev
# or individually: php artisan serve | php artisan queue:listen --tries=1 | npm run dev
```


---


## Running Tests


```bash
# Run all tests (Pest)
composer test
```


---


## Useful Commands


- Clear config cache: `php artisan config:clear`
- Fresh database: `php artisan migrate:fresh --seed`
- Queue listener (database): `php artisan queue:listen --tries=1`



