# News Aggregator Backend - Laravel 12

A Laravel 12-based news aggregator that fetches articles from multiple sources and provides a RESTful API for frontend consumption.

## Features

- Fetches articles from multiple news sources (NewsAPI, Event Registry, The Guardian, BBC News)
- Stores articles in a local database with relationships to sources, authors, and categories
- Provides API endpoints for searching and filtering articles
- Scheduled task for regular updates from data sources
- Proper error handling and logging

## Requirements

- PHP 8.2+
- Composer
- Laravel compatible database (MySQL, PostgreSQL, SQLite)

## Setup

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy `.env.example` to `.env` and configure your database and API keys:
   ```bash
   cp .env.example .env
   ```
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Run migrations:
   ```bash
   php artisan migrate
   ```
6. Configure your API keys in the `.env` file:
   ```
   NEWS_API_ORG_API_KEY=your_news_api_org_key
   GUARDIAN_API_KEY=your_guardian_api_key
   NEWS_API_AI_API_KEY=your_event_registry_api_key
   ```

## Available Data Sources

The application currently supports these data sources:
- NewsAPI.org
- Event Registry (NewsAPI.ai)
- The Guardian
- BBC News

## API Endpoints

- `GET /api/articles` - Get articles with optional search and filtering (requires API token)
  - Headers:
    - `Authorization: Bearer {token}` - Sanctum API token
  - Query parameters:
    - `search` - Search in title and content
    - `date` - Filter by publication date
    - `category` - Filter by category
    - `source` - Filter by source
    - `sources[]` - Filter by multiple sources (user preferences)
    - `categories[]` - Filter by multiple categories (user preferences)
    - `authors[]` - Filter by multiple authors (user preferences)

- `GET /api/articles/{id}` - Get a specific article (requires API token)
  - Headers:
    - `Authorization: Bearer {token}` - Sanctum API token

## Authentication

The API uses Laravel Sanctum for token-based authentication:

1. First, register a user account (if registration endpoint exists)
2. Obtain an API token by authenticating
3. Include the token in your requests:
   - Header: `Authorization: Bearer {your-token}`

Example:
```bash
curl -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..." \
     https://your-domain.com/api/articles
```

## Scheduled Tasks

The application includes a scheduled task that fetches new articles hourly:

```bash
php artisan articles:fetch
```

This command is automatically run hourly if the Laravel scheduler is configured.

## Job System

The application now uses a job-based system for fetching articles from data sources:

### Available Commands

- `php artisan articles:fetch` - Dispatches jobs to fetch articles from all configured data sources
- `php artisan articles:fetch-from-source {source}` - Dispatches a job to fetch articles from a specific data source (NewsApiOrg, NewsApiAi, Guardian, BbcNews)

### Job Classes

- `FetchAllArticlesJob` - Coordinates fetching from all data sources
- `FetchArticlesFromNewsApiOrgJob` - Fetches articles from NewsAPI.org
- `FetchArticlesFromNewsApiAiJob` - Fetches articles from Event Registry (NewsAPI.ai)
- `FetchArticlesFromGuardianJob` - Fetches articles from The Guardian
- `FetchArticlesFromBbcNewsJob` - Fetches articles from BBC News

### Queue Configuration

Make sure to configure and run a queue worker to process the jobs:

```bash
php artisan queue:work
```

For development, you can use:
```bash
php artisan queue:listen
```

## Running Tests

```bash
php artisan test
```

## Architecture

The application follows SOLID principles and uses several design patterns:

- **Repository Pattern**: Located in `app/Http/Repositories/` - Abstracts data access logic
- **Strategy Pattern**: Located in `app/Http/DataSources/` - Different implementations for various news APIs
- **Service Layer Pattern**: Located in `app/Http/Services/` - Encapsulates business logic
- **Job/Queue Pattern**: Located in `app/Jobs/` - Handles asynchronous processing of article fetching
- **Dependency Injection**: Used throughout the application for better testability and decoupling
- **Factory Pattern**: Used for creating model instances in tests (`database/factories/`)

### Component Locations:

- **Data Sources**: Located in `app/Http/DataSources/` - Handle fetching from external APIs
- **Repositories**: Located in `app/Http/Repositories/` - Handle database operations
- **Services**: Located in `app/Http/Services/` - Business logic layer
- **Jobs**: Located in `app/Jobs/` - Handle asynchronous processing of article fetching
- **Controllers**: Located in `app/Http/Controllers/` - Handle HTTP requests
- **Models**: Located in `app/Models/` - Represent database entities
- **Migrations**: Located in `database/migrations/` - Manage database schema changes
- **Factories**: Located in `database/factories/` - Create model instances for testing
- **Tests**: Located in `tests/` - Unit and feature tests

## Configuration

To add a new data source:

1. Create a new class in `app/Http/DataSources/` that implements `NewsSourceInterface`
2. Add the class to the $dataSourcesMap in `ArticleFetcherService`
3. Add a record to the `data_sources` table in the database

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open source and available under the MIT License.
