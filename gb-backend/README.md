# Go Bag Monitoring Checklist API

RESTful API for the DOST PCIEERD DMERT Go Bag monitoring checklist. The service supports Microsoft Azure login, token-based auth via Sanctum, role and permission management, and CRUD operations for checklist resources.

---

## Features

- Azure AD login via Socialite (Microsoft Azure provider)
- Sanctum API tokens for frontend/API authentication
- Role and permission support with Spatie Laravel Permission
- CRUD for categories, items, divisions, semesters, and roles
- Gobag submission and listing endpoints
- Seeded data for local demos and test runs

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Language | PHP 8.3+ |
| Authentication | Sanctum + Socialite (Microsoft Azure) |
| Authorization | Spatie Laravel Permission |
| Testing | Pest |
| Database | SQLite by default (or any Laravel-supported database) |
| Assets | Vite + Tailwind |

---

## Database Schema (high level)

- users: Azure-authenticated users
- categories: go bag categories
- items: category-linked checklist items
- divisions: organizational divisions
- semesters: academic periods
- gobags: checklist entries and seeded inventory records

---

## API Base URL

All API routes are prefixed with:

- `/api/v1`

Example local base URL:

- `http://localhost:8000/api/v1`

---

## API Endpoints


All endpoints are prefixed with `/api/v1`.


### Auth
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/auth/azure/redirect` | Returns Azure sign-in redirect response |
| GET | `/auth/azure/callback` | Handles Azure callback, creates/updates user, issues Sanctum token, then redirects to frontend URL with token query params |
| GET | `/auth/me` | Returns authenticated user profile (requires `auth:sanctum`) |
| POST | `/auth/logout` | Revokes current token (requires `auth:sanctum`) |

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

### Roles
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/roles` | List roles |
| GET | `/roles/{id}` | Show role |
| POST | `/roles` | Create role |
| PUT | `/roles/{id}` | Update role |
| DELETE | `/roles/{id}` | Delete role |

### Gobags
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/gobags` | List gobag records |
| GET | `/gobags/validated` | List validated gobag records (requires `auth:sanctum`) |
| GET | `/gobags/pending-count` | Get total pending gobag count |
| POST | `/gobags` | Submit gobag checklist (requires `auth:sanctum`) |
| PUT | `/gobags/validate/{id}` | Validate a gobag checklist record (requires `auth:sanctum`) |

---

## Azure and Frontend Environment Variables

Set these values in `.env`:

| Variable | Description |
|---|---|
| `AZURE_CLIENT_ID` | Azure app registration client ID |
| `AZURE_CLIENT_SECRET` | Azure app registration client secret |
| `AZURE_REDIRECT_URI` | Backend callback URL (must match Azure app redirect URI) |
| `AZURE_TENANT_ID` | Azure tenant ID |
| `FRONTEND_URL` | Frontend URL where callback redirects after login (example: `http://localhost:5173`) |
| `PROXY` | Optional proxy value used by Azure provider |

Auth callback behavior:

1. User signs in through Azure.
2. API creates/updates local user.
3. API creates Sanctum token.
4. API redirects to `FRONTEND_URL/?token=...&provider=azure`.

---

## Getting Started

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 18+ and npm
- SQLite (default) or another Laravel-supported database

### Installation

```bash
# 1. Clone repository
git clone <repo-url>
cd go-bag/gb-backend

# 2. Install PHP dependencies
composer install

# 3. Create environment file
cp .env.example .env
# On Windows (PowerShell), use:
# Copy-Item .env.example .env

# 4. Configure .env
# Set DB values and Azure variables above

# 5. Generate app key
php artisan key:generate

# 6. Run migrations and seeders
php artisan migrate --seed

# 7. (Optional) Create storage symlink
php artisan storage:link

# 8. Install frontend/tooling dependencies for Vite
npm install

# 9. Start local development services (server + queue + vite)
composer dev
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
- Queue listener: `php artisan queue:listen --tries=1`
- Run app server only: `php artisan serve`



