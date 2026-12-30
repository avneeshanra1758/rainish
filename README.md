# RAINISH INDIA — Static PHP Website

Premium static PHP website for **RAINISH INDIA** (Premium Aluminium & uPVC Doors & Windows, Glass Railing and Skylights), Ghaziabad.

Includes a built-in **Admin Panel** (no WordPress / Laravel required).

## Run on XAMPP

1. Place this folder at `C:\xampp\htdocs\rainish` (already the case if you are here).
2. Start **Apache** in XAMPP Control Panel.
3. Open: [http://localhost/rainish/](http://localhost/rainish/)

PHP 8.0+ recommended (SQLite PDO required for admin).

---

## Admin Panel

- URL: [http://localhost/rainish/admin/](http://localhost/rainish/admin/)
- Default login: `admin` / `Rainish@2026` (change under **Account** after first login)
- Docs: [admin/README.md](admin/README.md)

Manage products, pages, gallery, locations, SEO, contact & site settings. CKEditor is included for rich text. Content is stored in `storage/content/*.json` and loaded by the public site automatically.

---

## Where to edit content

| What to change | Prefer |
|---|---|
| Day-to-day content | **Admin panel** |
| Company / phones / address | Admin → Site Settings |
| Products & services | Admin → Products |
| Gallery | Admin → Gallery |
| Page copy (Home / About) | Admin → Pages |
| SEO titles & descriptions | Admin → SEO |
| Locations | Admin → Locations |

Legacy PHP configs in `config/` remain the fallback until CMS JSON files exist.

---

## Folder structure

```
rainish/
├── admin/             ← CMS (login, modules, CKEditor)
├── storage/           ← SQLite + JSON content (protected)
├── assets/uploads/    ← Admin-uploaded images
├── index.php, about.php, …
├── services/          ← Product detail pages
├── config/            ← Fallback PHP content
├── includes/          ← Templates + bootstrap
└── README.md
```
