# Go Bag Frontend


Vue 3 + Vite SPA for the Go Bag Monitoring Checklist. Provides user-facing checklist flows and admin management views, styled with PrimeVue (Aura theme) and Tailwind v4, with Pinia stores and Axios for API calls.


---


## Features


- Vue 3 SPA with Vue Router navigation
- State management via Pinia (theme and catalog/checklist state)
- PrimeVue components with Aura theme and dark mode toggle
- Tailwind v4 utility styling
- Axios client with bearer token injection from localStorage


---


## Tech Stack


| Layer | Technology |
|---|---|
| Framework | Vue 3 |
| Build | Vite 7 |
| UI | PrimeVue 4 + Aura theme, Tailwind v4 |
| State | Pinia |
| Routing | Vue Router 5 |
| HTTP | Axios |


---


## Environment


- `VITE_BASE_URL` — API base URL used by the Axios client in src/axios/api.js.
- `import.meta.env.BASE_URL` is used by the router history base in src/router/index.js.


Create a `.env` or `.env.local` with at least:


```
VITE_BASE_URL=http://localhost:8000/api/
```


---


## Project Structure (high level)


- src/main.js — app bootstrap, theme setup, PrimeVue config
- src/router/index.js — routes for landing, categories, checklist
- src/axios/api.js — configured Axios instance with auth token interceptor
- src/stores — Pinia stores (theme, auth, etc)
- src/views — pages (Landing, Admin/Category, User/Checklist, error views)
---


## Setup


```bash
# 1. Clone the repository
git clone <repo-url>
cd go-bag/gb-frontend


# 2. Install dependencies
npm install


# 3. Configure environment
cp .env.example .env
# set VITE_BASE_URL to your backend, e.g. http://localhost:8000/api/v1


# 4. Run the app in dev mode (Vite)
npm run dev


# 5. Build for production
npm run build


# 6. Preview the production build
npm run preview
```


Node version: use the engines constraint from package.json (Node ^20.19.0 or >=22.12.0).


---


## Scripts


- npm run dev — start Vite dev server
- npm run build — production build
- npm run preview — preview built assets


---


## Notes


- Auth token is read from localStorage key `auth_token` and sent as `Authorization: Bearer <token>`.
- Theme preset and dark-mode selector are configured in src/main.js; dark mode uses the `.dark` selector.



