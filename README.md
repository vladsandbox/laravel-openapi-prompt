# Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd laravel-openapi-prompt
```

### 2. Configure environment variables

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Edit `.env` and set:

```bash
DB_HOST=db
MYSQL_PORT=3306
MYSQL_PASSWORD=secret
MYSQL_DATABASE=prompt-db
MYSQL_USER=user
DB_CHARSET=utf8mb4
XDEBUG_MODE=off
```

### 3. Configure Laravel environment

Copy Laravel environment file:

```bash
cp app/.env.example app/.env
```

Edit `app/.env` and set your OpenAI API key:

```bash
OPENAI_API_KEY=your-api-key-here
OPENAI_MODEL=gpt-4o-mini
```

And database settings:

```bash
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=prompt-db
DB_USERNAME=user
DB_PASSWORD=secret
```

### 4. Install PHP dependencies

```bash
cd app
docker run --rm -v $(pwd):/app composer:latest install
cd ..
```

### 5. Start Docker containers

```bash
docker-compose up -d
```

This starts:
- **web** (nginx) on http://localhost:8080
- **php** (PHP 8.2+) on port 9000
- **db** (MySQL 8) on port 3306

### 6. Generate application key

```bash
docker-compose exec php php artisan key:generate
```

### 7. Run database migrations

```bash
docker-compose exec php php artisan migrate
```

### 8. Verify installation

Open browser: http://localhost:8080

## Running Tests

```bash
docker-compose exec php php artisan test
```

## Useful Commands

### View logs
```bash
docker-compose logs -f
```

### Access PHP container
```bash
docker-compose exec php bash
```

### Access MySQL
```bash
docker-compose exec db mysql -u user -psecret prompt-db
```

### Stop containers
```bash
docker-compose down
```
