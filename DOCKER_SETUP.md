# Docker Setup Guide

This guide explains how to run the Mini School Attendance System using Docker and Docker Compose.

## Prerequisites

- Docker (version 20.10 or higher)
- Docker Compose (version 2.0 or higher)

## Quick Start

### 1. Clone and Navigate to Project

```bash
cd mini-school-attendance-system-ai-cursor
```

### 2. Set Up Environment Variables

#### Backend Environment

Create `backend/.env` file:

```bash
# Option 1: Use Docker-specific template (recommended)
cp backend/.env.docker.example backend/.env

# Option 2: Use default template and update manually
cp backend/.env.example backend/.env
```

**Docker MySQL Credentials:**
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=attendance_user
DB_PASSWORD=password
```

**Full Docker Configuration:**
```env
APP_NAME="Mini School Attendance System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# MySQL Database (Docker)
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=attendance_user
DB_PASSWORD=password

# Redis Cache (Docker)
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_STORE=redis
QUEUE_CONNECTION=redis
```

#### Frontend Environment

Create `frontend/.env` file:

```bash
echo "VITE_API_URL=http://localhost:8000/api" > frontend/.env
```

### 3. Build and Start Containers

```bash
docker-compose up -d --build
```

This will:
- Build the backend PHP-FPM container
- Build the frontend Node.js container
- Start MySQL database
- Start Redis cache
- Start Nginx web server

### 4. Install Backend Dependencies

```bash
docker-compose exec app composer install
```

### 5. Generate Application Key

```bash
docker-compose exec app php artisan key:generate
```

### 6. Run Migrations

```bash
docker-compose exec app php artisan migrate
```

### 7. Seed Database (Optional)

```bash
docker-compose exec app php artisan db:seed
```

### 8. Install Frontend Dependencies

```bash
docker-compose exec frontend npm install
```

## Access the Application

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api
- **MySQL**: localhost:3306
  - Username: `attendance_user`
  - Password: `password`
  - Database: `attendance_system`
- **Redis**: localhost:6379

## Common Docker Commands

### View Running Containers

```bash
docker-compose ps
```

### View Logs

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f frontend
docker-compose logs -f nginx
docker-compose logs -f db
```

### Stop Containers

```bash
docker-compose stop
```

### Start Containers

```bash
docker-compose start
```

### Restart Containers

```bash
docker-compose restart
```

### Stop and Remove Containers

```bash
docker-compose down
```

### Stop and Remove Containers with Volumes (⚠️ This will delete database data)

```bash
docker-compose down -v
```

### Execute Commands in Containers

```bash
# Backend (Laravel)
docker-compose exec app php artisan migrate
docker-compose exec app php artisan tinker
docker-compose exec app composer install

# Frontend (Vue.js)
docker-compose exec frontend npm install
docker-compose exec frontend npm run build

# Database
docker-compose exec db mysql -u attendance_user -ppassword attendance_system
```

### Run Tests

```bash
docker-compose exec app php artisan test
```

### Generate Artisan Report

```bash
docker-compose exec app php artisan attendance:generate-report 2024-01 10A
```

## Troubleshooting

### Port Already in Use

If ports 8000, 5173, 3306, or 6379 are already in use, you can change them in `docker-compose.yml`:

```yaml
ports:
  - "8001:80"  # Change 8000 to 8001
```

### Permission Issues

If you encounter permission issues:

```bash
# Fix permissions for Laravel storage
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Issues

1. Ensure the database container is running:
   ```bash
   docker-compose ps db
   ```

2. Check database logs:
   ```bash
   docker-compose logs db
   ```

3. Verify environment variables in `backend/.env`:
   - `DB_HOST=db` (not `localhost` or `127.0.0.1`)
   - `DB_USERNAME=attendance_user`
   - `DB_PASSWORD=password`

### Clear Cache

```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
```

### Rebuild Containers

If you make changes to Dockerfiles:

```bash
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

## Development Workflow

### Making Code Changes

The Docker setup uses volume mounts, so your code changes are reflected immediately:

- **Backend**: Changes in `backend/` are immediately available
- **Frontend**: Changes in `frontend/` trigger hot reload

### Installing New Packages

**Backend:**
```bash
docker-compose exec app composer require package-name
```

**Frontend:**
```bash
docker-compose exec frontend npm install package-name
```

## Production Considerations

For production deployment:

1. Update `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Build frontend for production:
   ```bash
   docker-compose exec frontend npm run build
   ```
3. Use proper database credentials
4. Set up SSL/TLS certificates
5. Configure proper firewall rules
6. Use environment-specific docker-compose files

## Docker Services Overview

- **app**: Laravel PHP-FPM application
- **nginx**: Web server for serving the Laravel API
- **db**: MySQL 8.0 database
- **redis**: Redis cache server
- **frontend**: Vue.js development server

## Network

All services are connected via the `attendance-network` bridge network, allowing them to communicate using service names (e.g., `db`, `redis`, `app`).

## Volumes

- `dbdata`: Persistent storage for MySQL data
- `./backend:/var/www`: Backend code (mounted)
- `./frontend:/app`: Frontend code (mounted)

## Test Credentials

After seeding the database:

- **Email**: `test@example.com`
- **Password**: `password`

