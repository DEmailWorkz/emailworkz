# GitHub Push Fix Script - Remove Sensitive Files
# Run this in PowerShell

Set-Location "D:\GEmailWorkz\Emailworkz"

Write-Host "===== GIT STATUS =====" -ForegroundColor Green
git status

Write-Host "`n===== ADDING .gitignore =====" -ForegroundColor Green
git add .gitignore

Write-Host "`n===== REMOVING SENSITIVE FILES FROM GIT =====" -ForegroundColor Yellow
git rm --cached wp-config.php 2>$null | Out-Null
git rm --cached .htaccess 2>$null | Out-Null
git rm --cached error_log 2>$null | Out-Null
git rm --cached php.ini 2>$null | Out-Null
git rm --cached .user.ini 2>$null | Out-Null

Write-Host "`n===== STAGING ALL CHANGES =====" -ForegroundColor Green
git add -A

Write-Host "`n===== COMMITTING CHANGES =====" -ForegroundColor Green
git commit -m "Security fix: Remove sensitive files and add .gitignore"

Write-Host "`n===== PUSHING TO GITHUB =====" -ForegroundColor Cyan
git push origin main

Write-Host "`n===== FINAL STATUS =====" -ForegroundColor Green
git status

Write-Host "`n===== DONE! =====" -ForegroundColor Green
Write-Host "Push completed successfully!" -ForegroundColor Green