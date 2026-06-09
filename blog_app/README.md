Blog Management System (Core PHP + MySQL)

Overview
This is a minimal Blog Management System implemented in core PHP with MySQL. It satisfies the assessment requirements:
- User side: Blog listing, detail page, search and AJAX filtering by category and date
- Admin side: login, create/edit/delete blogs (title, content, category, image)
- Uses jQuery/AJAX for dynamic filtering (no page reload)
- Responsive UI using Bootstrap CDN

Quick setup (local)
1. Ensure PHP (>=8), MySQL and Apache/Nginx are installed.
2. Place the blog_app folder in your web server docroot (e.g., htdocs or www).
3. Create a MySQL database (e.g., blog_db) and import db.sql:
   mysql -u root -p blog_db < db.sql
4. Edit config.php and set DB_HOST, DB_NAME, DB_USER, DB_PASS.
5. Ensure uploads/ is writable by the web server: chmod 0755 uploads
6. Visit public/index.php in your browser for the frontend.
   Admin panel: admin/login.php

Default admin credentials (seeded in db.sql)
- username: admin
- password: password123

Deployment notes
- For shared/free hosts (000webhost, InfinityFree) upload the blog_app/public contents to the public_html root and place admin folder alongside it.
- Configure MySQL on the host and update config.php accordingly.

Files of interest
- public/: frontend files and AJAX API endpoints
- admin/: admin panel and CRUD pages
- db.sql: schema + sample data
- uploads/: uploaded images
- config.php: DB and admin config

License: MIT
