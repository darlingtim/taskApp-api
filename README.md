# TaskApp API

TaskApp API is a Laravel application for managing tasks and their associated comments. Tasks include a title, body, start date, and end date. The project is built with Laravel 6 and exposes versioned routes under `/api/v1`.

## Requirements

- PHP 7.2 or later, with the extensions required by Laravel 6
- Composer
- MySQL or another database supported by Laravel

## Setup

1. Install PHP dependencies:

	```sh
	composer install
	```

2. Create and configure the environment file:

	```sh
	cp .env.example .env
	```

	Set the database connection values in `.env` to match your local database.

3. Generate the application key and create the database tables:

	```sh
	php artisan key:generate
	php artisan migrate
	```

4. Start the development server:

	```sh
	php artisan serve
	```

The API is then available at `http://127.0.0.1:8000`.

## API Routes

Task routes are registered with the `/api/v1` prefix:

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/task` | List tasks |
| `POST` | `/api/v1/task` | Create a task |
| `POST` | `/api/v1/task/{id}` | Update a task |
| `DELETE` | `/api/v1/task/{id}` | Delete a task |

Task creation and updates validate `title`, `body`, `start_date`, and `end_date`. Dates must use a valid date format, the start date must be today or later, and the end date must be on or after the start date.

### Comment API Routes (Not Yet Implemented) - Coming Soon.
Commenting on tasks have been planned and will be implemented soon. The routes below document the planned API surface.

The following comment routes are declared, with `task_id` intended to identify the related task:

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/comment?task_id={task_id}` | List comments for a task |
| `POST` | `/api/v1/comment?task_id={task_id}` | Create a comment for a task |
| `PUT` | `/api/v1/comment/{id}?task_id={task_id}` | Update a comment |
| `DELETE` | `/api/v1/comment/{id}?task_id={task_id}` | Delete a comment |



## Development

Run the PHPUnit test suite with:

```sh
./vendor/bin/phpunit
```

## Author

Timothy Ododo

## License

This project is distributed under the MIT license, as declared in `composer.json`.
