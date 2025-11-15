# MySQL Database Credentials

This document contains the MySQL database credentials for the Mini School Attendance System.

## Docker Setup Credentials

When running with Docker, use these credentials:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=attendance_user
DB_PASSWORD=password
```

**Root User (for admin access):**
- Username: `root`
- Password: `rootpassword`

## Local Development Credentials

For local development without Docker, use your local MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=root
DB_PASSWORD=your_local_password
```

## Quick Setup

### Using Docker Template

```bash
cp backend/.env.docker.example backend/.env
```

This will automatically configure all MySQL credentials for Docker.

### Manual Setup

1. Copy the example file:
   ```bash
   cp backend/.env.example backend/.env
   ```

2. Update the database section in `backend/.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db              # Use 'db' for Docker, '127.0.0.1' for local
   DB_PORT=3306
   DB_DATABASE=attendance_system
   DB_USERNAME=attendance_user  # Use 'attendance_user' for Docker, 'root' for local
   DB_PASSWORD=password         # Use 'password' for Docker, your local password for local
   ```

## Database Access

### From Host Machine

```bash
# Using MySQL client
mysql -h 127.0.0.1 -P 3306 -u attendance_user -ppassword attendance_system

# Or using root
mysql -h 127.0.0.1 -P 3306 -u root -prootpassword attendance_system
```

### From Docker Container

```bash
# Access MySQL container
docker-compose exec db mysql -u attendance_user -ppassword attendance_system

# Or using root
docker-compose exec db mysql -u root -prootpassword attendance_system
```

## Creating Database Manually

If you need to create the database manually:

```sql
CREATE DATABASE attendance_system;
CREATE USER 'attendance_user'@'%' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON attendance_system.* TO 'attendance_user'@'%';
FLUSH PRIVILEGES;
```

## Security Notes

⚠️ **Important:** These are default credentials for development. For production:

1. Change all passwords to strong, unique values
2. Use environment variables or secrets management
3. Restrict database access to specific IPs
4. Use SSL/TLS for database connections
5. Regularly rotate passwords

## Troubleshooting

### Connection Refused

- Ensure Docker containers are running: `docker-compose ps`
- Check if MySQL container is healthy: `docker-compose logs db`
- Verify `DB_HOST` is set to `db` (not `localhost` or `127.0.0.1`) when using Docker

### Access Denied

- Verify credentials match those in `docker-compose.yml`
- Check if user exists: `docker-compose exec db mysql -u root -prootpassword -e "SELECT User FROM mysql.user;"`
- Reset password if needed

### Database Not Found

- Create database: `docker-compose exec db mysql -u root -prootpassword -e "CREATE DATABASE attendance_system;"`
- Run migrations: `docker-compose exec app php artisan migrate`

