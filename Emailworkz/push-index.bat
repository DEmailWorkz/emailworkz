@echo off
REM Push index.html to GitHub

cd /d "D:\GEmailWorkz\Emailworkz"

echo ===== ADDING index.html =====
git add public_html/index.html

echo.
echo ===== COMMITTING =====
git commit -m "Add GitHub Pages index.html homepage"

echo.
echo ===== PUSHING TO GITHUB =====
git push origin main

echo.
echo ===== DONE! =====
echo index.html has been pushed to GitHub!
echo Your site should be live at: https://emailworkz.co
echo.
echo Wait 1-2 minutes for GitHub to deploy the changes.
pause