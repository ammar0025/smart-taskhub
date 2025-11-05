# Smart TaskHub

A collaborative task management system designed for small teams. It allows users to create, assign, and track tasks in real-time, with smart notifications, activity logs, and role-based access control.

## Features

- **Role-Based Authentication & Authorization** - Multi-role access (Admin, Manager, Member) using Laravel's Gate & Policy system
- **Task Management** - Create, assign, and track tasks with nested relationships
- **Real-Time Notifications** - Asynchronous email and Slack notifications using Laravel Queues and Events
- **API Access** - RESTful APIs secured with Laravel Sanctum
- **Dashboard** - Caching, filtering, and aggregated statistics
- **Audit Trail** - Complete activity logging for all major actions
- **Team Management** - Create and manage teams with member roles
- **Comments & Attachments** - Add comments and attachments to tasks
- **Task Filtering** - Filter tasks by status, priority, team, and due date

## Installation

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run `php artisan key:generate`
5. Run `php artisan migrate --seed`
6. Configure your queue driver (Redis recommended) and cache driver
7. Set up Slack webhook URL in `.env` if using Slack notifications
8. Run `npm install` and `npm run build` for frontend assets
9. Start queue worker: `php artisan queue:work`

## Requirements

- PHP 8.2 or higher
- MySQL/PostgreSQL
- Redis (for queues and cache) - optional but recommended
- Composer
- Node.js and npm (for frontend assets)

## Tech Stack

- **Backend:** Laravel 11
- **Database:** MySQL/PostgreSQL
- **Cache:** Redis (recommended)
- **Queue:** Redis (recommended) or Database
- **Authentication:** Laravel Sanctum (API), Session (Web)
- **Activity Logging:** Spatie Laravel ActivityLog
- **Frontend:** Blade templates, TailwindCSS, Alpine.js

## Default Users (from seeder)

After running `php artisan db:seed`, you can login with:

- **Admin:** admin@taskhub.com / password
- **Manager:** manager@taskhub.com / password
- **Member:** member1@taskhub.com / password
- **Member:** member2@taskhub.com / password

## Project Structure

See [PROJECT_STRUCTURE.md](./PROJECT_STRUCTURE.md) for detailed documentation.

## API Documentation

### Authentication Endpoints

- `POST /api/register` - Register new user
- `POST /api/login` - Login and get token
- `GET /api/user` - Get authenticated user (requires token)
- `POST /api/logout` - Logout (requires token)

### Task Endpoints

- `GET /api/tasks` - List tasks (with filters)
- `GET /api/tasks/{id}` - Get task details
- `POST /api/tasks` - Create task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task
- `POST /api/tasks/{id}/assign` - Assign task to user
- `POST /api/tasks/{id}/complete` - Mark task as completed

### Team Endpoints

- `GET /api/teams` - List teams
- `GET /api/teams/{id}` - Get team details
- `POST /api/teams` - Create team
- `PUT /api/teams/{id}` - Update team
- `DELETE /api/teams/{id}` - Delete team
- `POST /api/teams/{id}/add-member` - Add member to team
- `DELETE /api/teams/{id}/remove-member` - Remove member from team

### Comment Endpoints

- `GET /api/tasks/{task}/comments` - Get task comments
- `POST /api/tasks/{task}/comments` - Add comment
- `PUT /api/comments/{id}` - Update comment
- `DELETE /api/comments/{id}` - Delete comment

All API endpoints require Sanctum authentication (Bearer token in Authorization header).

## Key Laravel Concepts Demonstrated

1. **Eloquent Relationships** - One-to-many, many-to-many, polymorphic
2. **Events & Listeners** - Event-driven architecture with queued listeners
3. **Gates & Policies** - Role-based authorization
4. **Caching** - Query result caching and dashboard statistics
5. **Query Scopes** - Reusable query filters
6. **Notifications** - Multi-channel notifications (email, Slack, database)
7. **Activity Logging** - Complete audit trail
8. **API Authentication** - Sanctum token-based authentication

## Environment Variables

Key environment variables to configure:

- `DB_*` - Database configuration
- `REDIS_*` - Redis configuration
- `QUEUE_CONNECTION` - Queue driver (redis/database/sync)
- `CACHE_STORE` - Cache driver (redis/database/file)
- `SLACK_WEBHOOK_URL` - Slack webhook for notifications
- `MAIL_*` - Email configuration

## License

MIT

