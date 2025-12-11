#!/bin/bash

for i in 21 22 23 24 25; do
  dir="daskomrec$i"
  if [ -d "$dir" ]; then
    echo "Processing $dir..."
    if [ ! -f "$dir/.env" ]; then
        if [ -f "$dir/.env.example" ]; then
            cp "$dir/.env.example" "$dir/.env"
            echo "  Created .env from .env.example"
        else
            echo "  WARNING: .env.example not found in $dir"
            continue
        fi
    else
        echo "  .env already exists in $dir"
    fi

    # Update Database Config
    sed -i 's/^DB_HOST=.*/DB_HOST=daskom_mysql/' "$dir/.env"
    sed -i "s/^DB_DATABASE=.*/DB_DATABASE=daskomrec$i/" "$dir/.env"
    sed -i 's/^DB_USERNAME=.*/DB_USERNAME=daskom/' "$dir/.env"
    sed -i 's/^DB_PASSWORD=.*/DB_PASSWORD=password/' "$dir/.env"
    echo "  Updated DB config for $dir"
  else
    echo "Directory $dir not found"
  fi
done

services=("daskomrec21" "daskomrec22" "daskomrec23" "daskomrec24" "daskomrec25")

echo "Starting deployment commands for all services..."

for service in "${services[@]}"; do
    echo "--------------------------------------------------"
    echo "Processing $service..."
    
    echo "Running migrations..."
    docker compose exec -T $service php artisan migrate --force
    
    echo "Generating key..."
    docker compose exec -T $service php artisan key:generate

    echo "Clearing caches..."
    docker compose exec -T $service php artisan optimize:clear
    
    echo "Optimizing..."
    docker compose exec -T $service php artisan optimize
    

    echo "Done with $service"
    echo "--------------------------------------------------"
done

echo "All services processed."

echo "Seeding demo users..."
docker compose exec -T daskom_mysql mysql -u daskom -ppassword < docker/mysql/seed_demo_users.sql
echo "Seeding completed."

