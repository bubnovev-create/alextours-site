# AlexTours site (alextours.work)

Static site exported from Tilda, cleaned of Tilda CDN dependencies.

- `page57665661.html` — Russian version (`/`)
- `page57714957.html` — Ukrainian version (`/ukr`)
- `send.php` — form handler (Telegram + email). Needs `tg_config.php` on server.
- `fonts/`, `images/`, `css/`, `js/` — local assets

Deploy: copy files to `~/domains/alextours.work/public_html` and create `tg_config.php` with bot token and chat id.
