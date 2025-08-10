# Minimalist PHP Starter

## Quick start (Docker Compose)

1. Copy `.env.example` to `.env` and edit credentials if you want.
2. Build and run:
```bash
docker-compose up --build -d
```
3. Visit: http://localhost:8080

The MariaDB database is initialized with `db/init.sql`. Contact messages are stored in `contact_messages`.

## Notes
- PHP reads DB credentials from environment variables for easy containerization.
- For production, secure your `.env` and consider placing a reverse proxy and using HTTPS (Let's Encrypt).
