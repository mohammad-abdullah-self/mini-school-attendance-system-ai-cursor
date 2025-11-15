#!/bin/bash

echo "🚀 Setting up Mini School Attendance System with Docker..."

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create backend .env if it doesn't exist
if [ ! -f backend/.env ]; then
    echo "📝 Creating backend/.env file..."
    if [ -f backend/.env.docker.example ]; then
        cp backend/.env.docker.example backend/.env
        echo "✅ Backend .env file created from Docker template"
    else
        cp backend/.env.example backend/.env
        
        # Update database settings for Docker
        sed -i 's/DB_HOST=127.0.0.1/DB_HOST=db/g' backend/.env 2>/dev/null || sed -i '' 's/DB_HOST=127.0.0.1/DB_HOST=db/g' backend/.env
        sed -i 's/DB_DATABASE=laravel/DB_DATABASE=attendance_system/g' backend/.env 2>/dev/null || sed -i '' 's/DB_DATABASE=laravel/DB_DATABASE=attendance_system/g' backend/.env
        sed -i 's/DB_USERNAME=root/DB_USERNAME=attendance_user/g' backend/.env 2>/dev/null || sed -i '' 's/DB_USERNAME=root/DB_USERNAME=attendance_user/g' backend/.env
        sed -i 's/DB_PASSWORD=$/DB_PASSWORD=password/g' backend/.env 2>/dev/null || sed -i '' 's/DB_PASSWORD=$/DB_PASSWORD=password/g' backend/.env
        sed -i 's/REDIS_HOST=127.0.0.1/REDIS_HOST=redis/g' backend/.env 2>/dev/null || sed -i '' 's/REDIS_HOST=127.0.0.1/REDIS_HOST=redis/g' backend/.env
        sed -i 's/CACHE_STORE=file/CACHE_STORE=redis/g' backend/.env 2>/dev/null || sed -i '' 's/CACHE_STORE=file/CACHE_STORE=redis/g' backend/.env
        sed -i 's/QUEUE_CONNECTION=sync/QUEUE_CONNECTION=redis/g' backend/.env 2>/dev/null || sed -i '' 's/QUEUE_CONNECTION=sync/QUEUE_CONNECTION=redis/g' backend/.env
        
        echo "✅ Backend .env file created and configured"
    fi
else
    echo "ℹ️  Backend .env file already exists"
fi

# Create frontend .env if it doesn't exist
if [ ! -f frontend/.env ]; then
    echo "📝 Creating frontend/.env file..."
    echo "VITE_API_URL=http://localhost:8000/api" > frontend/.env
    echo "✅ Frontend .env file created"
else
    echo "ℹ️  Frontend .env file already exists"
fi

# Build and start containers
echo "🔨 Building and starting Docker containers..."
docker-compose up -d --build

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Install backend dependencies
echo "📦 Installing backend dependencies..."
docker-compose exec -T app composer install

# Generate application key
echo "🔑 Generating application key..."
docker-compose exec -T app php artisan key:generate

# Run migrations
echo "🗄️  Running database migrations..."
docker-compose exec -T app php artisan migrate --force

# Seed database
echo "🌱 Seeding database..."
docker-compose exec -T app php artisan db:seed --force

# Install frontend dependencies
echo "📦 Installing frontend dependencies..."
docker-compose exec -T frontend npm install

# Rebuild specific service
docker-compose build --no-cache app
docker-compose build --no-cache frontend

echo ""
echo "✅ Setup complete!"
echo ""
echo "📍 Access the application:"
echo "   Frontend: http://localhost:5173"
echo "   Backend API: http://localhost:8000/api"
echo ""
echo "🔐 Test credentials:"
echo "   Email: test@example.com"
echo "   Password: password"
echo ""
echo "📋 Useful commands:"
echo "   View logs: docker-compose logs -f"
echo "   Stop containers: docker-compose stop"
echo "   Start containers: docker-compose start"
echo "   Restart containers: docker-compose restart"
echo "   Stop and remove: docker-compose down"
echo ""

