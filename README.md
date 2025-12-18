# Laravel REST API

## Overview

This project is a RESTful API built with Laravel. It is designed to handle background jobs, queue processing, authentication using JWT, and provide data to a frontend application (e.g., Vue.js).

The API follows standard REST principles and is suitable for scalable, production-ready applications.

---

## Tech Stack

 Backend: Laravel
 Database: MySQL / PostgreSQL
 Queue: Database Queue Driver
 Authentication: JWT
 Frontend (Consumer): Vue.js (or any client)

---

## Features

 RESTful API endpoints
 JWT-based authentication
 Background job processing using Laravel Queues
 Database-backed queue system
 Clean separation of concerns (Controllers, Services, Jobs)
 CORS-enabled for frontend consumption

---

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd project-name
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy the example environment file and update credentials:

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database and queue configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database_name
DB_USERNAME=username
DB_PASSWORD=password

QUEUE_CONNECTION=database
```

---

## Database Setup

Run migrations:

```bash
php artisan migrate
```

Create the queue tables (if not already created):

```bash
php artisan queue:table
php artisan migrate
```

This will create the following tables:

 `jobs`
 `failed_jobs`

---

## Queue & Jobs

### Dispatching a Job

Jobs are used to handle long-running tasks such as API data fetching or heavy processing.

Example:

```php
MyJob::dispatch($data);
```

### Running the Queue Worker

To process jobs:

```bash
php artisan queue:work
```

For development:

```bash
php artisan queue:listen
```

> Note: If the `jobs` table is empty, ensure:
>
>  `QUEUE_CONNECTION=database`
>  Queue worker is running
>  Jobs are being dispatched correctly

---

## Authentication (JWT)

### Login

```http
POST /api/login
```

Request Body:

```json
{
  "email": "user@example.com",
  "password": "password"
}
```

Response:

```json
{
  "access_token": "jwt_token_here",
  "token_type": "bearer",
  "expires_in": 3600
}
```

### Using the Token

Include the token in the Authorization header:

```http
Authorization: Bearer <token>
```

### Logout

```http
POST /api/logout
```

This invalidates the JWT token on the client side.

---

## API Endpoints

| Method | Endpoint    | Description        |
| ------ | ----------- | ------------------ |
| POST   | /api/login  | User login         |
| POST   | /api/logout | User logout        |
| GET    | /api/data   | Fetch stored data  |
| POST   | /api/data   | Store data via job |

---

## CORS Configuration

CORS is configured in:

```bash
config/cors.php
```

Ensure your frontend domain is allowed:

```php
'allowed_origins' => [''],
```

---

## Folder Structure (Key Parts)

```text
app/
 ├── Jobs/          # Background jobs
 ├── Http/
 │   ├── Controllers/
 │   └── Middleware/
 ├── Models/

routes/
 ├── api.php        # API routes

config/
 ├── queue.php
```

---

## Running the Application

```bash
php artisan serve
```

API will be available at:

```
http://127.0.0.1:8000/api
```

---

## Best Practices

 Use Jobs for heavy tasks
 Always run queue workers in production using Supervisor
 Secure API routes using JWT middleware
 Validate all incoming requests

---

## License

This project is open-source and available under the MIT License.

---

## Author

Developed by Robel Yohannes
