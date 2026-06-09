Laravel Conversion Script

This workspace includes a script that will create a full Laravel application inside this folder and scaffold the Blog Management System required by the assessment.

What the script does
- Uses Composer to create a new Laravel project at blog_app/blog_laravel
- Configures the project to use SQLite by default for easy local setup
- Generates models, migrations, controllers, and views for:
  - Posts (title, short_description, content, image, category_id, created_at)
  - Categories (name)
  - Admin (username, password)
- Adds database seeders with a default admin (username: admin, password: password123) and sample categories/posts
- Adds frontend routes and Blade views for blog listing, detail, and AJAX filtering (jQuery)
- Adds a simple admin panel with login and CRUD for posts

How to run (on your machine)
1. Ensure you have PHP (>=8.x), Composer, and SQLite installed.
2. Open PowerShell in the workspace root and run:
   cd blog_app
   pwsh .\setup_laravel.ps1

The script will prompt you to continue when running composer (it runs commands). After it finishes, you can run:
   cd blog_laravel
   php artisan migrate --seed
   php artisan serve

Open http://127.0.0.1:8000 to view the frontend and http://127.0.0.1:8000/admin to view the admin panel.

Notes
- If you prefer MySQL, update .env accordingly before migrating.
- The script is idempotent: if blog_laravel already exists it will skip creation and attempt to apply scaffolding.

If you want me to run all these commands here, I can’t execute them in your environment, but the script automates everything and you only need to run it locally once.
