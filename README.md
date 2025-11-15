# Mini School Attendance System

A comprehensive school attendance management system built with Laravel backend and Vue.js frontend, featuring AI-assisted development workflow documentation.

## Features

### Backend (Laravel 12)
- ✅ Student Management (CRUD operations)
- ✅ Attendance Module with bulk recording
- ✅ Monthly attendance reports with query optimization
- ✅ Service Layer architecture
- ✅ Custom Artisan command for report generation
- ✅ Events/Listeners for attendance notifications
- ✅ Redis caching for attendance statistics
- ✅ Laravel Sanctum authentication
- ✅ Unit tests for critical features

### Frontend (Vue 3)
- ✅ Student List page with search, filter, and pagination
- ✅ Attendance Recording interface with bulk actions
- ✅ Real-time attendance percentage calculation
- ✅ Dashboard with today's summary and monthly charts
- ✅ Modern UI with responsive design

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2+, MySQL/PostgreSQL, Redis
- **Frontend**: Vue 3 (Composition API), Pinia, Vue Router, Chart.js
- **Authentication**: Laravel Sanctum
- **Testing**: PHPUnit

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js 20+ and npm
- MySQL/PostgreSQL
- Redis (optional, for caching)

## Installation

### Backend Setup

1. Navigate to the backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=your_username
DB_PASSWORD=your_password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

6. Run migrations:
```bash
php artisan migrate
```

7. Seed the database (optional):
```bash
php artisan db:seed
```

8. Start the development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

### Frontend Setup

1. Navigate to the frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Create a `.env` file:
```env
VITE_API_URL=http://localhost:8000/api
```

4. Start the development server:
```bash
npm run dev
```

The frontend will be available at `http://localhost:5173`

## Database Setup

### Using MySQL

```sql
CREATE DATABASE attendance_system;
```

Update your `.env` file with the database credentials and run:
```bash
php artisan migrate
```

### Using PostgreSQL

```sql
CREATE DATABASE attendance_system;
```

Update your `.env` file:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=attendance_system
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Then run:
```bash
php artisan migrate
```

## API Endpoints

### Authentication
- `POST /api/register` - Register a new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user (requires auth)
- `GET /api/user` - Get authenticated user (requires auth)

### Students
- `GET /api/students` - List students (with pagination, search, filters)
- `POST /api/students` - Create student
- `GET /api/students/{id}` - Get student details
- `PUT /api/students/{id}` - Update student
- `DELETE /api/students/{id}` - Delete student

### Attendance
- `POST /api/attendance/bulk` - Record bulk attendance
- `GET /api/attendance/report/{month}/{class}` - Get monthly report
- `GET /api/attendance/statistics` - Get attendance statistics
- `GET /api/attendance/today-summary` - Get today's summary
- `GET /api/attendance/students` - Get students for attendance recording
- `GET /api/attendance/student/{studentId}` - Get student attendance history

## Artisan Commands

Generate monthly attendance report:
```bash
php artisan attendance:generate-report {month} {class}
```

Example:
```bash
php artisan attendance:generate-report 2024-01 10A
```

## Testing

Run the test suite:
```bash
cd backend
php artisan test
```

## Test Credentials

After seeding the database, you can use:
- Email: `test@example.com`
- Password: `password`

## Docker Setup (Optional)

A Docker setup is available for easy deployment. 

### Quick Docker Start

1. **Set up environment files:**
   ```bash
   cp backend/.env.example backend/.env
   echo "VITE_API_URL=http://localhost:8000/api" > frontend/.env
   ```

2. **Update backend/.env database settings:**
   
   **Option 1 (Recommended):** Use Docker template
   ```bash
   cp backend/.env.docker.example backend/.env
   ```
   
   **Option 2:** Manual configuration
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=attendance_system
   DB_USERNAME=attendance_user
   DB_PASSWORD=password
   REDIS_HOST=redis
   CACHE_STORE=redis
   QUEUE_CONNECTION=redis
   ```

3. **Build and start containers:**
   ```bash
   docker-compose up -d --build
   ```

4. **Install dependencies and setup:**
   ```bash
   docker-compose exec app composer install
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   docker-compose exec app php artisan db:seed
   docker-compose exec frontend npm install
   ```

5. **Access the application:**
   - Frontend: http://localhost:5173
   - Backend API: http://localhost:8000/api

For detailed Docker instructions, see [DOCKER_SETUP.md](./DOCKER_SETUP.md)

## Project Structure

```
mini-school-attendance-system/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Models/
│   │   ├── Services/
│   │   ├── Events/
│   │   ├── Listeners/
│   │   └── Console/Commands/
│   ├── database/migrations/
│   ├── routes/api.php
│   └── tests/
├── frontend/                # Vue.js SPA
│   ├── src/
│   │   ├── api/
│   │   ├── stores/
│   │   ├── views/
│   │   └── router/
│   └── package.json
├── README.md
├── AI_WORKFLOW.md
└── .env.example
```

## Development

### Backend Development
- Follow PSR-12 coding standards
- Use SOLID principles
- Write tests for new features
- Use service layer for business logic

### Frontend Development
- Use Composition API
- Follow Vue 3 best practices
- Use Pinia for state management
- Keep components small and reusable

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Write tests
5. Submit a pull request

## License

This project is open-sourced software licensed under the MIT license.

## AI Development Documentation

See [AI_WORKFLOW.md](./AI_WORKFLOW.md) for detailed documentation on AI-assisted development workflow.

