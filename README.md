# 🏠 House Visitor Portal (Core PHP 8.1+ · MySQL 8 · vanilla JS)

Visitors scan a QR code, sign in with name, phone and a photo, and the photo plays on the floor 1, 2 and 3 TVs. Staff manage it from a separate admin area.

## Screens
| # | Screen | File |
|---|---|---|
| 1 | Welcome (lavender/pink, house illustration, name card) | `index.php` |
| 2 | Phone number (contact, Guest/Family, returning-visitor recognition) | `phone.php` |
| 3 | Camera / upload (photo, floor, individual/family, thought) | `photo.php` → `save_photo.php` |
| 4 | Success (green tick, photo preview, Finish) | `success.php` |
| 5 | Admin dashboard (dark-green sidebar, stats, recent photos, 3 TV controls) | `admin.php` (`admin_login.php`, `admin_logout.php`) |
| 6 | TV slideshow (full screen, house name, floor label, caption) | `tv.php?floor=1\|2\|3` |

## Live slideshow everywhere
The same live slideshow plays on the floor TVs, on the visitor's success page (right after uploading) and on the admin dashboard. All three read `slides.php`, check for new photos every 4 seconds and play a new upload immediately.

## Separate visitor and admin sides
- A logged-in admin who opens any visitor page is redirected to the dashboard, so admins never use visitor screens.
- Logging in as admin ends any visitor flow in that browser.
- Visitors cannot see admin data: every admin page requires the admin session and otherwise redirects to the login.

## Rules
- Name: letters only (no numbers). Mobile: exactly 10 digits.
- After uploading, the visitor sees the live TV slideshow on the success page; the admin dashboard shows the same live slideshow.

## Setup (local)
1. Create the database and tables (database, user and password are all `student`):
   `mysql -u root -p < database.sql`
   (If you imported an earlier version, run `migration.sql` once instead: it changes the visitor key to name + phone.)
2. Put the folder in your web root (XAMPP `htdocs`) or run `php -S 0.0.0.0:8000` inside it. Make `uploads/` writable.
3. Open `/setup_admin.php` once to create the admin account, then delete that file.
4. Visitors: `/index.php` (make this the QR code; phone cameras need HTTPS or localhost). Admin: `/admin_login.php`.
5. TVs: open `/tv.php?floor=1`, `/tv.php?floor=2`, `/tv.php?floor=3`.

Optional: copy `.env.example` to `.env` to change DB settings or the house name.

## Database tables
`admins`, `visitors` (unique phone and device token), `photos` (type, floor, message), `tv_settings` (per-floor on/off and seconds).

## Notes
- Every photo appears on all three TVs. The floor chosen by the visitor is recorded for the admin only.
- A returning visitor (matched by name + phone number, so people sharing a device or phone never see each other's data) sees their previous photo and can tick "Use this photo again" to post it again with a new message. Admin delete keeps the file until no entry uses it.
- Uploads: JPG/PNG/WebP, 8 MB max, renamed randomly, PHP execution blocked in `uploads/`.
- Admin passwords are hashed; forms use CSRF tokens; all queries are prepared statements.
