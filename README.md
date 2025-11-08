# Task Management API (Laravel)

## Setup
1. Clone the repo
2. Run `composer install`
3. Copy `.env.example` to `.env` and update DB credentials
4. Run `php artisan migrate`
5. Run `php artisan serve`

## Authentication
- Register: `POST /api/register`
- Login: `POST /api/login` → returns token
- Include `Authorization: Bearer {token}` in all task endpoints.

## Endpoints
| Method | Endpoint | Description |
|--------|-----------|--------------|
| POST | /api/register | Register user |
| POST | /api/login | Login user |
| GET | /api/tasks | List tasks (with optional ?status=completed) |
| POST | /api/tasks | Create task |
| GET | /api/tasks/{id} | Show task |
| PUT | /api/tasks/{id} | Update task |
| DELETE | /api/tasks/{id} | Delete task |

Supports **filtering by status** and **pagination**.

GitHub: https://github.com/Charlesuwaje/Task-Api.git