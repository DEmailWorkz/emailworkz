@echo off
cd /d "D:\GEmailWorkz\Emailworkz"

REM Add the modified wp-config.php
"C:\Program Files\Git\bin\git.exe" add public_html/wp-config.php

REM Commit the fix
"C:\Program Files\Git\bin\git.exe" commit -m "Fix: Pages settings 404 error - Dynamic WP_HOME and WP_SITEURL detection" -m "" -m "Assisted-By: Gordon"

REM Push to GitHub
"C:\Program Files\Git\bin\git.exe" push origin main

echo.
echo Fix committed and pushed to GitHub!
pause
