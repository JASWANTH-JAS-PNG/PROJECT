Deployment instructions (Render)

1. Create a new Web Service on Render using "Static Site" or "Web Service" (choose PHP support).
2. Push the repository to GitHub.
3. On Render, connect the GitHub repo and select the blog_app/public folder as the web root.
4. Set environment variables or create a file blog_app/config.local.php with DB credentials.
5. Create a managed PostgreSQL/MySQL database on Render and import blog_app/db.sql.
6. Ensure uploads/ path is writable (use managed disk or object storage if necessary).

Alternate: 000webhost/InfinityFree
- Upload contents of blog_app/public to public_html and place admin, uploads, and config.php alongside.
- Create MySQL DB in hosting control panel and import db.sql.
- Update config.php with host/user/password.
- Ensure uploads/ permission is writable.

Note: For production, change seeded admin password and secure config.local.php (do not commit credentials).
