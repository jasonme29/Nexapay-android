# NEXAPAY Web Admin

Responsive organization workspace built with React, TypeScript and Vite.

## Local development

1. Install Node.js 22 or newer.
2. Copy `.env.example` to `.env.local`.
3. Set `VITE_NEXAPAY_API_BASE_URL` to the reachable Laravel API base ending in `/api/v1/`.
4. From this directory run:

```sh
npm install
npm run dev
```

Open `http://localhost:5173`. The API must allow this origin in `CORS_ALLOWED_ORIGINS` and accept bearer-token requests.

## Production

The root Docker Compose stack builds this app into an Nginx static container and serves it through Caddy at `ADMIN_DOMAIN`. The API base is injected at build time from `APP_DOMAIN`. Configure the API's CORS allow-list to exactly match the admin HTTPS origin.

## Security notes

- Access tokens are stored in browser `sessionStorage` and are cleared on sign-out. This is an internal testing approach, not a substitute for a reviewed production web-authentication architecture.
- Deploy only over HTTPS.
- Keep CORS origins restrictive.
- Use a strict Content Security Policy and review dependencies before public launch.
- The console exposes only organization-scoped API routes. Platform-super-admin controls are not implemented.
