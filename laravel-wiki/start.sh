#!/bin/bash

echo "🚀 Starting Laravel Wiki Application..."
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Error: Docker is not running. Please start Docker first."
    exit 1
fi

# Build and start containers
echo "📦 Building and starting Docker containers..."
docker compose up -d --build

# Wait for services to be ready
echo "⏳ Waiting for services to be ready..."
sleep 5

# Check if containers are running
if docker compose ps | grep -q "Up"; then
    echo ""
    echo "✅ Application is ready!"
    echo ""
    echo "🌐 Access the application at: http://localhost:8080"
    echo ""
    echo "📋 Useful commands:"
    echo "  - View logs:        docker compose logs -f"
    echo "  - Stop containers:  docker compose down"
    echo "  - Run tests:        docker compose exec app php artisan test"
    echo "  - Enter app shell:  docker compose exec app bash"
    echo ""
else
    echo ""
    echo "⚠️  Warning: Some containers may not be running properly."
    echo "   Check the logs with: docker compose logs"
fi
