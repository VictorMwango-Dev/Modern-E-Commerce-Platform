# Server Status & Management

## ✅ Server is Running

Your PHP server is now running on **http://localhost:8080**

## Access Your Website

- **Main Store**: http://localhost:8080/
- **Seller Dashboard**: http://localhost:8080/seller.html
- **API Endpoints**: http://localhost:8080/api/

## Server Management

### Start Server

**Option 1: Use the script**
```bash
./start_server.sh
```

**Option 2: Manual start**
```bash
cd /home/overlord55/website
php -S localhost:8080
```

### Stop Server

Press `Ctrl+C` in the terminal where the server is running, or:

```bash
# Find and kill the process
pkill -f "php -S localhost:8080"
```

### Check if Server is Running

```bash
# Check process
ps aux | grep "php -S localhost:8080" | grep -v grep

# Check port
lsof -i :8080

# Test connection
curl -I http://localhost:8080/
```

### Restart Server

```bash
# Stop
pkill -f "php -S localhost:8080"

# Start
cd /home/overlord55/website && php -S localhost:8080 &
```

## Troubleshooting

### Port Already in Use

If port 8080 is busy:
```bash
# Find what's using it
lsof -i :8080

# Kill it
kill -9 <PID>

# Or use a different port
php -S localhost:8081
```

### Server Won't Start

1. Check PHP is installed: `php -v`
2. Check you're in the right directory: `pwd`
3. Check for errors in terminal output

## Background Server

The server is currently running in the background. To see logs or stop it:

```bash
# Find the process
ps aux | grep "php -S localhost:8080"

# Kill it
pkill -f "php -S localhost:8080"
```

## Quick Commands

```bash
# Start server
./start_server.sh

# Check status
curl -I http://localhost:8080/

# Stop server
pkill -f "php -S localhost:8080"
```

