# Mini Blog CMS (PHP + MySQL)

Simple Blog CMS built with core PHP and MySQL. Good starter project to demonstrate CRUD, file upload, and basic authentication.

## Features
- Admin login (sessions)
- Create / Edit / Delete posts
- Image upload for posts (stored in /uploads)
- Public listing, single post view, search
- MySQL schema provided

## Quick setup (local - XAMPP)
1. Place folder in your web root (e.g., `C:/xampp/htdocs/blog-cms`)
2. Create database and import `setup.sql`
3. Update DB credentials in `includes/db.php` if needed
4. Start Apache & MySQL, visit `/public/index.php`
5. Admin login sample: username: `admin`, password: `admin123`

## GitHub
Initialize git and push to your repo. Example:
```
git init
git add .
git commit -m "Initial commit - Mini Blog CMS"
git branch -M main
git remote add origin https://github.com/Gopinathanbu/blog-cms.git
git push -u origin main
```
