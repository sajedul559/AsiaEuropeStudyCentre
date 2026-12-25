# AESC CMS

AsiaEuropeStudyCentre CMS 

## Description

Laravel CMS Applications.

## Prerequisites

Before you begin, ensure you have met the following requirements:

-   [Composer](https://getcomposer.org/) installed v2.7.4
-   [PHP](https://www.php.net/) installed v^8.3
-   [Laravel](https://laravel.com/) v11

## Setup Instructions

To set up this project locally, follow these steps:

1. Clone the repository:

    ```bash
    git@github.com:sajedul559/AsiaEuropeStudyCentre.git
    ```

2. Navigate into the project directory:

    ```bash
    cd AsiaEuropeStudyCentre
    ```

3. Install PHP dependencies using Composer:

    ```bash
    composer install
    ```


5. Copy the `.env.example` file and rename it to `.env`:

    ```bash
    cp .env.example .env
    ```

6. Generate an application key:

    ```bash
    php artisan key:generate
    ```

7. Configure your database settings in the `.env` file.

8. Run database migrations:

    ```bash
    php artisan migrate
    ```

9. Setup passport:

    ```bash
    php artisan passport:keys
    ```

    ```bash
    php artisan passport:client --personal --name="AsiaEuropeStudyCentre-cms"
    ```

10. Compile front-end assets:

    ```bash
    npm run dev
    # or
    yarn dev
    ```

11. Start the development server:

    ```bash
    php artisan serve
    ```

12. Visit `http://localhost:8000` in your browser to see the application.

## Usage

Provide instructions on how to use your application here. Include any necessary steps, commands, or configurations.
