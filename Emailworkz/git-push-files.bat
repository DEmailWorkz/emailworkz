cd /d D:\GEmailWorkz\Emailworkz
"C:\Program Files\Git\bin\git.exe" add Dockerfile
"C:\Program Files\Git\bin\git.exe" add docker-compose.yml
"C:\Program Files\Git\bin\git.exe" add .dockerignore
"C:\Program Files\Git\bin\git.exe" add render.yaml
"C:\Program Files\Git\bin\git.exe" add wp-config.php
"C:\Program Files\Git\bin\git.exe" add RENDER-DEPLOYMENT.md
"C:\Program Files\Git\bin\git.exe" commit -m "Deploy: Add Docker files for Render"
"C:\Program Files\Git\bin\git.exe" push origin main
pause
