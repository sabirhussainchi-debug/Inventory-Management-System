# InventoryPro

A web-based Inventory Management System built with PHP and MySQL.

**Live demo:** (https://inventoryms.site.je/)

## Features
- Register, login and logout with hashed passwords
- Admin and user roles
- Product create, read, update and delete with image upload
- Categories, search, filters and pagination
- Dashboard with statistics and recent activity
- Mock payment and order history
- Email notifications (optional setup)

## Tech Stack
HTML, CSS, JavaScript, PHP (PDO), MySQL

## Run Locally
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the project to `C:\xampp\htdocs\inventory`.
3. Run `database.sql` in phpMyAdmin.
4. Check the database settings in `app/db.php`.
5. Open `http://localhost/inventory` and register. The first account becomes admin.

## Roles
| Action | Admin | User |
|---|---|---|
| View, search and buy products | Yes | Yes |
| Add, edit and delete products | Yes | No |
| Manage categories and users | Yes | No |

## Email Setup (optional)
Set your Gmail address and App Password in `app/extras.php`. Never commit real passwords.

## Test Payment
Use card `4242 4242 4242 4242`. No real money is charged.

