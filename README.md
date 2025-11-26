# PHP CRUD Application

This is a simple CRUD application for managing products.

## Installation

1.  Clone the repository.
2.  Create a `config.php` file by copying the `config.php.example` file.
3.  Update the `config.php` file with your database credentials.
4.  Create a database named `testphp` and import the `database.sql` file (not included, you'll need to create it).
5.  Run the application using a PHP server.

## Security Improvements

This application has been refactored to address several security vulnerabilities, including:

*   SQL Injection
*   Cross-Site Scripting (XSS)
*   Cross-Site Request Forgery (CSRF)
*   Insecure Error Handling
*   Hardcoded Credentials
