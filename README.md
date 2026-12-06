# TaskFlow – Project & Task Management System

TaskFlow is a Laravel-based project and task management application built to demonstrate practical full-stack software engineering skills, REST API development, authentication, authorization, and database management.

## Features

### Authentication & User Management
- Custom user registration and login
- Secure logout
- Role-based access control
- Admin user management

### Project Management
- Create, view, update, and delete projects
- Project ownership and access control
- Project due dates

### Task Management
- Create, update, view, and delete tasks
- Assign tasks to users
- Task priorities: Low, Medium, High
- Task status management
- Search and filter tasks
- Pagination

### Collaboration
- Task comments
- Task attachments
- Activity logs
- Notifications with unread indicators

### REST API
- Laravel Sanctum token authentication
- Protected API endpoints
- Project CRUD operations
- Nested task CRUD operations
- Request validation and JSON responses

## Technology Stack

- PHP 8.2
- Laravel 12
- MySQL
- Bootstrap 5.3
- JavaScript
- jQuery
- Laravel Sanctum
- HTML & CSS

## Installation

### Requirements

- PHP 8.2 or later
- Composer
- MySQL
- Node.js and npm

### 1. Clone the repository

```bash
git clone https://github.com/prakashsamarasinghe/taskflow.git
cd taskflow
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

Copy `.env.example` to `.env`.

```bash
copy .env.example .env
```

Configure your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL before running migrations.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Create the storage link

```bash
php artisan storage:link
```

### 7. Install frontend dependencies

```bash
npm install
npm run build
```

### 8. Start the application

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## REST API Documentation

Base URL:

`http://127.0.0.1:8000/api`

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/login` | Authenticate and obtain an API token |
| POST | `/logout` | Revoke the authenticated token |

### Projects

| Method | Endpoint | Description |
|---|---|---|
| GET | `/projects` | List projects |
| POST | `/projects` | Create a project |
| PUT | `/projects/{id}` | Update a project |
| DELETE | `/projects/{id}` | Delete a project |

### Tasks

| Method | Endpoint | Description |
|---|---|---|
| GET | `/projects/{projectId}/tasks` | List project tasks |
| POST | `/projects/{projectId}/tasks` | Create a task |
| PUT | `/projects/{projectId}/tasks/{id}` | Update a task |
| DELETE | `/projects/{projectId}/tasks/{id}` | Delete a task |

### API Authentication

Protected endpoints use Laravel Sanctum authentication.

After logging in, include the returned token in the request header:

```http
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

## Security

- Password hashing
- Authentication and authorization
- Project ownership checks
- Request validation
- Protected API routes
- File upload validation

## Project Purpose

TaskFlow was developed as a practical software engineering portfolio project to demonstrate Laravel application development, relational database design, REST API implementation, authentication, and Git-based version control.

## Author

**Prakash Samarasinghe**

GitHub: https://github.com/prakashsamarasinghe

Repository: https://github.com/prakashsamarasinghe/taskflow