# Elijah’s Sovereign Portfolio & CMS

A production-ready personal portfolio and lightweight CMS: public storytelling site with a secured Filament admin, PostgreSQL, and a contact inquiry pipeline.

## Tech stack

| Layer | Technology |
|--------|------------|
| Framework | [Laravel 11](https://laravel.com/docs/11.x) |
| Database | [PostgreSQL](https://www.postgresql.org/) (recommended in production) |
| Admin & UI | [Filament PHP v3](https://filamentphp.com/) |
| Styling | [Tailwind CSS v4](https://tailwindcss.com/) (via Vite) |
| Interactive UI | [Livewire](https://livewire.laravel.com/) (bundled with Filament) |

## Key features

- **Dynamic theme engine** — public color themes (e.g. Indigo, Neon, Forest modes) via site settings, backed by configuration and CSS variables.
- **Automated career journey carousel** — swipe or arrow navigation for experiences with rich context.
- **IoT & project showcase** — highlight work such as SmartBin integration and other projects with media and links.
- **Filament-powered site settings** — manage copy, nav labels, assets, and theme from `/admin` (allow-listed email only).
- **Integrated contact inquiry system** — validated Livewire form with honeypot; inquiries stored in the application database.

## Requirements

- PHP 8.3+ with required extensions (see Laravel docs; `pdo_pgsql` for PostgreSQL)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) (LTS) and npm
- PostgreSQL (or SQLite for quick local dev)

## Fresh install (local)

1. **Clone the repository and enter the project directory.**

2. **Environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Edit `.env` and set at minimum: `APP_URL`, `DB_*` (PostgreSQL or SQLite), `FILAMENT_ALLOWED_EMAIL` (the email you will use for the admin user), and optional `THEME_DEFAULT`, `LINKEDIN_*`, `GITHUB_PROFILE_URL`.

3. **Install PHP and JavaScript dependencies and build front-end assets**

   ```bash
   composer install
   npm install
   npm run build
   ```

4. **Database**

   ```bash
   php artisan migrate
   ```

5. **Storage link** (serves uploaded files from `public/storage`)

   ```bash
   php artisan storage:link
   ```

6. **Create the Filament admin user** (interactive; use the same email as `FILAMENT_ALLOWED_EMAIL`)

   ```bash
   php artisan make:filament-user
   ```

7. **Run the app**

   ```bash
   php artisan serve
   ```

   Or use the Composer script: `composer run dev` (if configured) for server + queue + Vite in parallel.

### Admin access

- Only users whose `email` **exactly matches** `FILAMENT_ALLOWED_EMAIL` (case-insensitive) can open the Filament panel at `/admin`. This is enforced in `App\Models\User::canAccessPanel()`.
- This project does **not** use Filament Shield. Permissions are email allow-listing plus Filament’s built-in auth. If you add Shield or policies later, document them in this file.

## Production checklist

- Set `APP_ENV=production`, `APP_DEBUG=false`, and a real `APP_URL` (with `https`).
- Set strong `DB_PASSWORD` and restrict database access.
- Configure real mailer (`MAIL_*`) so inquiry notifications (if you add them) and password resets work.
- After deployment, optimize caches and autoloading:

  ```bash
  php artisan optimize
  ```

  This runs `config:cache`, `event:cache`, `route:cache`, and `view:cache` where applicable. Re-run `php artisan optimize:clear` when you change config or views and need a cold refresh.

- Run `npm run build` in your release pipeline (or commit built assets, depending on your strategy).

## Testing

```bash
php artisan test
```

## License

This project is private / academic work unless otherwise specified by the author.

## Author

Elijah — [GitHub: Elijah991](https://github.com/Elijah991) (or your public profile, if published).
