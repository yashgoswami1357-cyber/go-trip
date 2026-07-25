# Go Trip

Simple PHP travel site demo. This repository contains static PHP pages with a shared `routes.php` helper and a `main.php` router.

Quick start

1. Place the project in your web root (example: `C:/xampp/htdocs/Go-Tip`).
2. Start Apache (XAMPP) and visit: `http://localhost/Go-Tip/index.php`.

Notes

- Navigation/links are centralized in `routes.php`. Each page includes it and uses `route('name')`.
- `main.php` is a small router that can redirect by page query (optional).
- `db.php` is ignored by `.gitignore` because it may contain credentials. Create a `db.example.php` with placeholder values if you need to document DB setup.

Files of interest

- `index.php` — homepage (contains navbar include)
- `routes.php` — central route map and `route()` helper
- `main.php` — optional router page
- `db.php` — local DB script (ignored)

Contributing / Push

This repo is already initialized and pushed. To make further local changes:

```bash
git add .
git commit -m "Your message"
git push
```
