@echo off
cd /d "D:\GEmailWorkz\Emailworkz"

echo Adding Docker and deployment files...
"C:\Program Files\Git\bin\git.exe" add Dockerfile docker-compose.yml .dockerignore render.yaml wp-config.php RENDER-DEPLOYMENT.md

echo Committing changes...
"C:\Program Files\Git\bin\git.exe" commit -m "Add Docker containerization for Render deployment" -m "- Dockerfile: PHP 8.2 Apache with MySQL support" -m "- docker-compose.yml: Local dev environment with MySQL" -m "- Dynamic WP_HOME/WP_SITEURL detection in wp-config.php" -m "- Fixes: 404 error on Pages settings" -m "" -m "Assisted-By: Gordon"

echo Pushing to GitHub...
"C:\Program Files\Git\bin\git.exe" push origin main

echo.
echo ✓ Docker setup committed and pushed!
echo.
echo Next steps:
echo 1. Go to https://dashboard.render.com
echo 2. Connect your GitHub repository
echo 3. Deploy the service
echo 4. Update DNS to point to Render's CNAME
pause
