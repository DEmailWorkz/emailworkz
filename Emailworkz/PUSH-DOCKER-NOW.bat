@echo off
setlocal enabledelayedexpansion

cd /d "D:\GEmailWorkz\Emailworkz"

echo Adding Docker files to Git...
git add Dockerfile docker-compose.yml .dockerignore render.yaml wp-config.php RENDER-DEPLOYMENT.md

echo Committing...
git commit -m "Add Docker containerization for Render deployment - Fix Pages 404 error"

echo Pushing to GitHub...
git push origin main

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✓ Files successfully pushed to GitHub!
    echo.
    echo Next: Go back to Render and retry the deployment
    echo Render will now find the Dockerfile
) else (
    echo.
    echo ✗ Error pushing to GitHub
    echo Check your Git configuration
)

pause
