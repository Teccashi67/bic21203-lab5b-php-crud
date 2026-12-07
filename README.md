# BIC21203 Lab 5b: Server-Side Scripting (PHP) - CRUD Form

- **Name:** Muhammad Imran Hakim Bin Zulkifli
- **Matric No:** CI250136
- **Course:** BIC21203 Web Development (Section 2)

## Files
- `lab_5b.sql` - SQL script to create the `Lab_5b` database and `users` table.
- `Database.php` - MySQL connection class (`Lab_5b` database).
- `User.php` - CRUD methods (`createUser`, `getUsers`, `getUser`, `updateUser`, `deleteUser`).
- `register_form.php` & `insert.php` - Registration page and script to insert new users with hashed passwords.
- `login.php` & `authenticate.php` - Login page, password verification, and session creation.
- `read.php` - Session-protected page displaying all users with Update and Delete actions.
- `update_form.php` & `update.php` - Session-protected form and script to edit a user's details.
- `delete.php` - Session-protected script to delete a user.
- `logout.php` - Ends the user session and redirects to `login.php`.
- `index.php` - Redirects to `read.php` if logged in, or `login.php` otherwise.
- `style.css` - Simple CSS styling for the forms and tables.

## How to Run
1. Copy the `lab_5b` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and run `lab_5b.sql` to create the `Lab_5b` database and `users` table.
4. Open `http://localhost/lab_5b/register_form.php` to register users, then log in at `http://localhost/lab_5b/login.php`.

## Output Screenshots
### Registration Page
![Registration Page](screenshots/lab5b_register.png)

### Login Page & Error Handling
![Login Page](screenshots/lab5b_login.png)
![Login Error](screenshots/lab5b_login_error.png)

### Users List & CRUD Actions
![Users List](screenshots/lab5b_read.png)
![Update User](screenshots/lab5b_update_form.png)
![After Delete](screenshots/lab5b_after_delete.png)
