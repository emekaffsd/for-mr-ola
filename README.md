# Laravel Project Management System

## 🧰 Stack Used

- **Backend:** Laravel (PHP Framework)
- **Frontend:** Blade Templating Engine, Tailwind was only for a responsive table to save time. As I was not sure if the assessment wanted us to use a framework.
- **Database:** MySQL (or any SQL-based DB configured in `.env`)

---

## ⚙️ Technical Overview

This project is a role-based project management application built with Laravel and Blade. The following best practices and architectural principles were adhered to:

### ✅ MVC Architecture
- The application is structured around the **Model-View-Controller** paradigm.
- Logic is separated into Controllers, Business Services, and Models, ensuring maintainability and scalability.

### ✅ Separation of Concerns
- Clear separation between database operations, controller logic, and views.
- Custom services are used for encapsulating authentication logic.

### ✅ Security Best Practices
- Passwords are hashed using Laravel’s built-in bcrypt hashing.
- Email validation, CSRF protection, and route protection (middleware) are implemented.
- Deactivated users are blocked from logging in.

### ✅ Error Handling and Input Validation
- Laravel’s built-in request validation is used extensively.
- Custom error messages are returned to users for better UX.
- Authentication errors and business logic errors (like deactivated users) are handled gracefully.

---

## 🔄 Workflow and Setup Instructions

### 1. Unzip the Project Folder
Extract the files to your desired working directory.

### 2. Environment Setup
Edit the `.env` file with your database credentials:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```


### 3. Install Dependencies
Run the following commands in your terminal:

```bash
composer install
npm install && npm run dev
php artisan key:generate
```

### 4. Run migrations and seeders
```bash
php artisan migrate --seed
```
This will:

Create all required tables.

Add 12 users: 11 regular users and 1 super admin.

Add 12 project entries for testing.

### 5. Default Credentials
All seeded users use the same password:
Password1

### Admins

```bash
admin@olaniwunajayi.com (Admin)

userone@olaniwunajayi.com (Admin)

usertwo@olaniwunajayi.com (Admin)
```

### 6. Getting Started
Since there's no landing page, start directly from authentication routes:

Login: /login

Register: /register

Once logged in:

Only users with the admin role will see the "Admin Function" button.

Regular users have limited access to admin-only features.

### 7. Key Behaviours
Deactivated Users: Cannot log in and will see the message:
"Your account has been deactivated."

Assigning Tasks: Projects cannot be assigned to deactivated admins.

Admin Access: Only users with an admin role can:

Manage users.

View all projects.

Access the admin-specific actions and features.