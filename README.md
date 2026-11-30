# SimplePOS TFA5

SimplePOS TFA5 is a four-page Laravel application created for the activity **From Zero to Four Pages: Laravel POS Foundations**.

The project demonstrates Laravel routes, controllers, Blade templates, reusable layouts, static PHP arrays, and responsive CSS design.

## Application Pages

| Page | Route | Controller |
|---|---|---|
| Home | `/` | `PageController@home` |
| About | `/about` | `PageController@about` |
| Customers | `/customers` | `CustomerController@index` |
| Users | `/users` | `UserController@index` |

## Features

- Four connected Laravel pages
- Reusable Blade layout and navigation
- Active navigation link highlighting
- Five static customer records
- Five static staff records
- Blade `@foreach` loops for displaying records
- Responsive customer and user tables
- Active and inactive status badges
- Responsive interface for desktop and mobile devices
- Custom CSS without an external frontend framework

## Project Structure

```text
app/
â””â”€â”€ Http/
    â””â”€â”€ Controllers/
        â”œâ”€â”€ PageController.php
        â”œâ”€â”€ CustomerController.php
        â””â”€â”€ UserController.php

resources/
â””â”€â”€ views/
    â”œâ”€â”€ layouts/
    â”‚   â””â”€â”€ app.blade.php
    â”œâ”€â”€ customers/
    â”‚   â””â”€â”€ index.blade.php
    â”œâ”€â”€ users/
    â”‚   â””â”€â”€ index.blade.php
    â”œâ”€â”€ home.blade.php
    â””â”€â”€ about.blade.php

public/
â””â”€â”€ css/
    â””â”€â”€ style.css

routes/
â””â”€â”€ web.php
```

## Technologies Used

- PHP 8.2
- Laravel 12
- Blade Template Engine
- HTML5
- CSS3
- Composer

## Data Source

This activity intentionally uses static PHP arrays inside the customer and user controllers. No application database is required to display the records.

## Local Installation

1. Clone the repository:

```bash
git clone https://github.com/silvergunn/IT0049_TFA5.git
```

2. Open the project directory:

```bash
cd IT0049_TFA5
```

3. Install PHP dependencies:

```bash
composer install
```

4. Create the environment file:

```bash
copy .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Start the Laravel development server:

```bash
php artisan serve
```

7. Open the application:

```text
http://127.0.0.1:8000
```

## Testing

Run the Laravel test suite with:

```bash
php artisan test
```

Current result:

```text
Tests: 2 passed
```

## Author

**Enzo Gonzales**
IT0049 â€“ Web Systems and Technologies
