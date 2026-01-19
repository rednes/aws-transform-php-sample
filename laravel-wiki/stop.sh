#!/bin/bash

echo "🛑 Stopping Laravel Wiki Application..."
echo ""

docker compose down

echo ""
echo "✅ All containers stopped."
echo ""
echo "To start again, run: ./start.sh"
echo "To remove all data, run: docker compose down -v"
echo ""
