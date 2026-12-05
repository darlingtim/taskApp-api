# TaskApp API

TaskApp API is a Laravel application for managing tasks and their associated comments. Tasks include a title, body, start date, and end date. The project is built with Laravel 6 and exposes versioned routes under `/api/v1`.

## Requirements

- PHP 7.4, with the extensions required by Laravel 6 and Scribe
- Composer 1.10 for this Laravel 6 dependency set
- MySQL or another database supported by Laravel

## Setup

1. Install PHP dependencies with Composer 1:

	```sh
	composer install
	```

2. Create and configure the environment file:

	```sh
	cp .env.example .env
	```

	Set the database connection values in `.env` to match your local database.
	Set `APP_URL` to the application's base URL (default: `http://localhost:8000`).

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

## API Documentation

Scribe generates the OpenAPI definition from Laravel routes and controller PHPDoc. Swagger UI renders that definition as the interactive API documentation.

Regenerate the documentation after changing API routes or controller PHPDoc:

```sh
php artisan scribe:generate
```

With the application running, use these endpoints:

| Endpoint | Description |
| --- | --- |
| `/api/v1/docs` | Interactive Swagger UI |
| `/api/v1/scribe.openapi` | Generated OpenAPI definition loaded by Swagger UI |
| `/api/v1/scribe` | Scribe's reference page |

The OpenAPI server URL is relative by default, so Swagger UI works behind HTTPS proxies. Set `SCRIBE_BASE_URL` to an absolute URL only when the API is hosted on another origin.

Swagger UI assets are loaded from the unpkg CDN, so the browser needs network access to render the interface.

Scribe scans routes under `/api/v1/*`. Add PHPDoc descriptions and parameter tags to new actions, then regenerate the docs. Comment routes are planned but not implemented yet; they will appear in the generated definition after their controller actions are implemented and the docs are regenerated.

### Task API

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/task` | List tasks |
| `POST` | `/api/v1/task` | Create a task |
| `POST` | `/api/v1/task/{id}` | Update a task |
| `DELETE` | `/api/v1/task/{id}` | Delete a task |

Task creation and updates validate `title`, `body`, `start_date`, and `end_date`. The start date must be today or later, and the end date must be on or after the start date.

### Comment API (Coming Soon)

Commenting on tasks is planned and will be implemented soon. These routes are declared as the planned API surface; the comment actions are not yet implemented. Once implemented, Scribe will include them in the interactive reference when it is regenerated.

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
