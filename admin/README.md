# RAINISH Admin Panel

CMS for the RAINISH INDIA website — manage products, pages, gallery, SEO, locations and site settings.

## Open admin

1. Start Apache (XAMPP).
2. Open: [http://localhost/rainish/admin/](http://localhost/rainish/admin/)
3. First visit auto-creates the admin user and seeds content from `config/*.php`.

### Default login

- **Username:** `admin`
- **Password:** `Rainish@2026`

Change the password immediately under **Account**.

Optional: run [install.php](install.php) once to verify seeding.

## Folder structure

```
admin/
├── index.php              Dashboard
├── login.php / logout.php
├── bootstrap.php          Loads core
├── config.php             Admin settings (paths, default user)
├── assets/css|js          Admin UI
├── core/                  Auth, Database, ContentStore, Uploader…
├── includes/              Layout chrome
└── modules/               One folder per feature (easy to extend)
    ├── settings/
    ├── services/
    ├── pages/
    ├── gallery/
    ├── locations/
    ├── seo/
    ├── media/
    └── account/

storage/                   Protected (no public access)
├── admin.sqlite           Users + activity log
├── content/*.json         Live CMS data (site uses these)
└── backups/YYYY-mm-dd/    Auto backups on each save

assets/uploads/            Public uploaded images
```

## How content reaches the website

1. Admin saves JSON into `storage/content/`.
2. `includes/bootstrap.php` loads those JSON files over PHP config defaults.
3. Until you save in admin, the site keeps using `config/*.php` as before.

## Adding a new admin module later

1. Create `admin/modules/your-module/index.php`
2. Register it in `admin/config.php` → `modules`
3. Reuse `layout-header.php` / `layout-footer.php`, `ContentStore`, CSRF helpers

## Security notes

- Change default password after first login.
- `storage/` is blocked via `.htaccess`.
- Uploads disallow PHP execution.
- CSRF tokens on all POST forms.
- Sessions are HttpOnly + SameSite=Lax.
