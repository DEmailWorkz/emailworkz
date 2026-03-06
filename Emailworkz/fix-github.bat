@echo off
REM GitHub Push Fix Script - Remove Sensitive Files

cd /d "D:\GEmailWorkz\Emailworkz"

REM Check git status
echo ===== GIT STATUS =====
git status

REM Add .gitignore
echo.
echo ===== ADDING .gitignore =====
git add .gitignore

REM Remove sensitive files from tracking
echo.
echo ===== REMOVING SENSITIVE FILES FROM GIT =====
git rm --cached wp-config.php
git rm --cached .htaccess
git rm --cached error_log
git rm --cached php.ini
git rm --cached .user.ini

REM Add all changes
echo.
echo ===== STAGING ALL CHANGES =====
git add -A

REM Commit changes
echo.
echo ===== COMMITTING CHANGES =====
git commit -m "Security fix: Remove sensitive files and add .gitignore"

REM Push to GitHub
echo.
echo ===== PUSHING TO GITHUB =====
git push origin main

REM Check final status
echo.
echo ===== FINAL STATUS =====
git status

echo.
echo ===== DONE! =====
echo Push completed successfully!
pause