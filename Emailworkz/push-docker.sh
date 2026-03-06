#!/bin/bash
cd "D:/GEmailWorkz/Emailworkz"

echo "Adding Docker files to Git..."
git add Dockerfile docker-compose.yml .dockerignore render.yaml wp-config.php RENDER-DEPLOYMENT.md

echo "Committing..."
git commit -m "Add Docker containerization for Render deployment - Fix Pages 404 error" -m "- Dockerfile: PHP 8.2 Apache with MySQL support" -m "- docker-compose.yml: Local dev environment" -m "- Fixed wp-config.php: Dynamic WP_HOME/WP_SITEURL" -m "" -m "Assisted-By: Gordon"

echo "Pushing to GitHub..."
git push origin main

echo ""
echo "✓ Files pushed to GitHub!"
