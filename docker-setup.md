# Docker Setup for Sortex India Website

## Quick Start

1. **Clone the repository:**
```bash
git clone https://github.com/MAHIRE-7/sortex.git
cd sortex
```

2. **Copy Docker config:**
```bash
cp config.docker.php config.php
```

3. **Run with Docker Compose:**
```bash
docker-compose up -d
```

4. **Access the website:**
- Website: http://localhost:8080
- Admin Panel: http://localhost:8080/admin
- Admin Login: admin/admin123

## Custom MySQL Init File

If you have your own MySQL init file, replace `init.sql` with your file and restart:

```bash
# Replace init.sql with your file
cp your-database-file.sql init.sql

# Restart containers
docker-compose down
docker-compose up -d
```

## Environment Variables

Modify `docker-compose.yml` to change:
- Database credentials
- Port mappings
- Volume mounts

## Troubleshooting

- Check logs: `docker-compose logs`
- Restart: `docker-compose restart`
- Clean rebuild: `docker-compose down && docker-compose up --build`