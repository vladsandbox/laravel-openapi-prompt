### 1. Clone the repository

```bash
git clone https://github.com/vladsandbox/laravel-openapi-prompt
cd laravel-openapi-prompt
```

### 2. Configure environment variables

Copy `.env.example` to `.env`:

Edit `.env` and set:

```bash
DB_HOST=db
MYSQL_PORT=3306
MYSQL_PASSWORD=your-password-here
MYSQL_DATABASE=your-database-name-here
MYSQL_USER=your-username-here
DB_CHARSET=utf8mb4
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
DB_DATABASE=your-database-name-here
DB_USERNAME=your-username-here
DB_PASSWORD=your-password-here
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