#!/bin/bash

# Array of service names
services=("daskomrec21" "daskomrec22" "daskomrec23" "daskomrec24" "daskomrec25")

echo "Starting database seeding for all services..."

for service in "${services[@]}"; do
    echo "--------------------------------------------------"
    echo "Seeding $service..."
    
    docker compose exec -T $service php artisan db:seed

    echo "Done with $service"
    echo "--------------------------------------------------"
done

echo "All seeders processed."
