# Tasks for Today – Laravel Task Management System

**IT0049 – TSA4 Final Project**

A Laravel-based Task Management System featuring full CRUD functionality, user authentication, task archiving, and email notifications.

## Project Overview

Tasks for Today is a web-based task management application developed using Laravel. It allows users to manage their daily tasks through an organized interface while providing authentication and email notification features.

## Features

- **Task Management (CRUD):** Create, view, edit, and delete tasks.
- **User Authentication:** Secure login and registration using Laravel Breeze.
- **Task Status:** Track tasks as pending or completed.
- **Task Archiving:** Archive tasks using the `is_archived` field.
- **Email Notifications:** Send an email notification when a task is marked as completed.
- **Developer Profile:** Display developer information.

## Technologies Used

- PHP
- Laravel 12
- MySQL
- Laravel Breeze
- HTML and CSS
- JavaScript
- Tailwind CSS

## Installation and Setup

1. Clone this repository:

   ```bash
   git clone https://github.com/winfred001300/TSA4-Laravel-Full-CRUD-Auth-Email.git
   ```

2. Navigate to the project directory:

   ```bash
   cd TSA4-Laravel-Full-CRUD-Auth-Email
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Install frontend dependencies:

   ```bash
   npm install
   ```

5. Create your environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, you can use:

   ```powershell
   Copy-Item .env.example .env
   ```

6. Generate the application key:

   ```bash
   php artisan key:generate
   ```

7. Configure your database and mail settings in `.env`.

8. Run database migrations:

   ```bash
   php artisan migrate --seed
   ```

9. Build frontend assets:

   ```bash
   npm run build
   ```

10. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

## Email Configuration

Configure the mail settings in your `.env` file according to your chosen mail service. Never upload your actual `.env` file or email credentials to GitHub.

## Project Information

- **Course:** IT0049
- **Activity:** TSA4 Final Project
- **Framework:** Laravel 12
- **Repository:** [TSA4-Laravel-Full-CRUD-Auth-Email](https://github.com/winfred001300/TSA4-Laravel-Full-CRUD-Auth-Email)

## License

This project was developed for academic purposes.
