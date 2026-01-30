# Lumbi's Cakes - Online Cake Shop

A modern, dynamic cake shop website built with PHP, HTML, JavaScript, and CSS.

## Features
- User registration and authentication
- Product catalog with dynamic loading
- Shopping cart functionality
- Custom cake ordering system
- Secure checkout with Stripe
- Order history
- Responsive design

## Setup Instructions
1. Install PHP 8.1 or higher
2. Install Composer
3. Run `composer install`
4. Copy `.env.example` to `.env` and configure your database settings
5. Import the database schema from `database/schema.sql`
6. Configure your web server to point to the `public` directory
7. Start the development server: `php -S localhost:8000 -t public`

## Project Structure
```
├── public/          # Public assets and entry point
├── src/             # PHP source code
├── templates/       # HTML templates
├── database/        # Database schema and migrations
├── assets/         # CSS, JS, and images
└── config/         # Configuration files
```
