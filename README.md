Blog Management System — Submission

Repository: https://github.com/JASWANTH-JAS-PNG/PROJECT

Live site: <PUT_LIVE_SITE_URL_HERE>
Admin panel: <PUT_LIVE_ADMIN_URL_HERE>
Admin credentials (seeded):
- username: admin
- password: password123

Quick setup (if reviewer wants to run locally)
1. Copy blog_app/config.example.php to blog_app/config.local.php and set DB_HOST, DB_NAME, DB_USER, DB_PASS.
2. Create MySQL database and import schema/data:
   mysql -u root -p blog_db < blog_app/db.sql
3. Ensure blog_app/uploads is writable by the web server.
4. Serve frontend (from repo root):
   php -S localhost:8000 -t blog_app/public
5. Open http://localhost:8000 for the frontend and http://localhost:8000/admin/login.php for admin.

Notes
- AJAX filtering (category, date, search) is implemented using jQuery; API endpoint: blog_app/public/api/filter.php
- Admin panel provides create/edit/delete for posts; image uploads saved to blog_app/uploads
- Do NOT commit config.local.php or real DB credentials. Change seeded admin password after first login.

Files of interest
- blog_app/ (application)
- blog_app/public/ (frontend + AJAX endpoints)
- blog_app/admin/ (admin panel)
- blog_app/db.sql (schema + seed)
- blog_app/config.example.php (copy to config.local.php)

Contact
- Repository owner: https://github.com/JASWANTH-JAS-PNG
