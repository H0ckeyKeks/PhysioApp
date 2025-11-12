# PhysioApp

PhysioApp is an application designed to support physiotherapy exercises. Its implementation is based on the existing specifications for the project.

PhysioApp is a web application designed to support physiotherapy exercises. 
This project is implemented based on the requirements specified in the project specification (Pflichtenheft).

## Features
- User management (patients, therapists)
- Display and management of exercises
- Progress tracking
- Database-backed storage of exercise data

## Installation
1. Clone the repository:
   ```bash
   git clone <repo-url>
   ```
   
2. Change into project directory:
    ```bash
    cd PhysioApp
    ```

3. Install dependencies:
    ```bash
    composer install
    ```

4. Configure your environment variables in .env (e.g., database credentials)

5. Create the database and run migrations:
    ```bash
    php bin/console doctrine:migrations:migrate
    ```

6. Start the Symfony development server:
    ```bash
    symfony serve
    ```
    or
    ```bash
    php -S localhost:8000 -t public
    ```

## Project Structure
