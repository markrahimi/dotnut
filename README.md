# Dot Nut — dotnut.com.au

| Folder | What it is |
| --- | --- |
| `wp-theme/dotnut/` | The WordPress theme. This is what the live site runs. |
| `deploy/` | Docker setup of the server (WordPress, MariaDB) and `dotnut.sh` (install, domain, backup). |
| `dotnut/` | The approved static HTML design, kept as the visual reference. |

## Publish a change

```bash
git add -A
git commit -m "What changed"
git push server main   # updates the live site
git push origin main   # GitHub copy
```

A push to `server` is refused if a theme PHP file has a syntax error.
After changing CSS or JS, raise `DN_VERSION` in `wp-theme/dotnut/functions.php` so visitors get the new file.

## What is not in git

Text and images edited in Elementor, products, orders and form messages live in the WordPress database.
Back them up on the server:

```bash
cd /root/dotnut/site/deploy && ./dotnut.sh backup
```

Passwords are in `deploy/.env` on the server only.
