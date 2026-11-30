# Camagru

A small Instagram-like web application: take a picture with your webcam (or upload one),
superpose it with an overlay (composition done **server-side** with GD), and share it in a
public gallery where connected users can like and comment.

Stack: **PHP 8 (standard library only) + Apache + MariaDB**, front in **vanilla HTML/CSS/JS**
(Tailwind used as a CSS-only framework), all containerized with **docker compose**.

## Setup

1. Copy `.env.example` to `.env` and fill in the values:
   - `MYSQL_*`: database credentials (any values, the DB is created on first start).
   - `GMAIL_USER` / `GMAIL_PASS`: a Gmail address and an [app password](https://myaccount.google.com/apppasswords)
     used to send verification / reset / notification emails through SMTP (msmtp).
   - `APP_URL`: public URL of the app (default `http://localhost:8080`).
   - `ALICE_*`, `BOB_*`, `CHARLIE_*` (`_USERNAME`, `_MAIL`, `_PASSWORD`): three verified demo accounts,
     created with a few pictures, comments and likes when the database is empty (`src/mock/seed.php`).
     Leave one of them empty to skip the demo data.
2. Start everything:

```sh
make            # = docker compose up -d --build
```

Other rules: `make down`, `make logs`, `make db` (MariaDB shell), `make clean` (drops the DB volume),
`make fclean` (also removes images and uploaded pictures), `make re`.

The app is served on http://localhost:8080.

> The database schema (`sql/init.sql`) only runs when the DB volume is created.
> After changing it, reset with `make clean`.

## Features

- Sign up with email verification link, login by username **or** email, logout from any page.
- Password reset by email.
- Profile settings: change username, email, password, and comment-notification preference.
- Editing page (auth only): webcam preview with live overlay preview, zero, one or several overlays
  stacked on the picture, upload fallback (PNG/JPEG), server-side composition, thumbnails
  of previous pictures with deletion (owner only).
- Public gallery: paginated, ordered by creation date, likes and comments for connected
  users, email notification to the author on new comments (opt-out in settings).

## Security

- Passwords hashed with bcrypt, prepared statements everywhere (PDO).
- CSRF token required on every state-changing request.
- All user-generated content rendered with `textContent` (no HTML injection).
- Uploads validated server-side (base64 decode + `getimagesizefromstring`, PNG/JPEG only,
  8 MB max) and re-encoded through GD; deletions restricted to the owner and to the
  uploads directory.
- Session cookies are `HttpOnly` + `SameSite=Lax`, session id regenerated at login.
