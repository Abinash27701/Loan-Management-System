# Loan Management System

A core PHP Loan Management System built for secure loan application, role-based access control, repayment tracking, and reporting.

## Features
- Secure authentication with role-based access control: `admin` and `borrower`
- Admin panel for user management, loan type configuration, application approval, and reporting
- Borrower portal for loan application, document upload, status view, and repayment overview
- Prepared statements, CSRF protection, session hardening, and input sanitization
- Responsive Bootstrap UI with reusable components
- Database schema with normalization, foreign keys, and indexing for performance

## Project Structure
- `config/` - application configuration
- `public/` - web root, entrypoint, assets
- `app/core/` - base MVC classes, auth, validation, helpers
- `app/controllers/` - request controllers
- `app/models/` - data models
- `app/views/` - PHP view templates
- `storage/uploads/` - uploaded borrower documents
- `sql/schema.sql` - database schema and seed data

## Installation
1. Copy the project into your XAMPP `htdocs` folder.
2. Ensure `public/` is served by your web server. For XAMPP, point your browser to `http://localhost/lms_project/public`.
3. Create the database and seed data:
   - Open phpMyAdmin or use the MySQL CLI.
   - Run the SQL file located at `sql/schema.sql`.
4. Update database credentials in `config/config.php` if needed.
5. Ensure `storage/uploads/` is writable by the web server.

## Default Admin
- Email: `admin@example.com`
- Password: `Admin@123`

## Security Notes
- Uses prepared statements for all database queries.
- Protects forms with CSRF tokens.
- Escapes output with `htmlspecialchars`.
- Validates input both on the frontend and backend.

## Deployment
- Configure your web server to serve `public/index.php` as the app entry point.
- Use HTTPS and set `session.cookie_secure=1` in production.
- Ensure `storage/uploads/` is not directly executable.

## Extending the Application
- Add pagination and search filters in the controllers and views.
- Implement PDF/CSV export for reports using a library like `dompdf` or `League\Csv`.
- Add full repayment payment processing and overdue calculators.
