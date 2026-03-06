# EmailWorkz Deployment Guide - Render

## Quick Start

Your WordPress site is now containerized and ready to deploy to Render. Follow these steps:

### Step 1: Push to GitHub

```bash
cd D:\GEmailWorkz\Emailworkz
git add Dockerfile docker-compose.yml .dockerignore render.yaml wp-config.php
git commit -m "Add Docker containerization for Render deployment"
git push origin main
```

### Step 2: Deploy to Render

1. Go to https://dashboard.render.com
2. Click "New +" → "Web Service"
3. Connect your GitHub repository (DEmailWorkz/emailworkz)
4. Configure:
   - **Name**: emailworkz
   - **Runtime**: Docker
   - **Branch**: main
   - **Region**: US (Oregon)

5. **Environment Variables** (add these):
   - `DB_HOST`: Your MySQL host (or use Render PostgreSQL instead)
   - `DB_NAME`: emailwor_emailworkznew
   - `DB_USER`: emailwor_emusern
   - `DB_PASSWORD`: [Enter password]
   - `WP_HOME`: https://emailworkz.co
   - `WP_SITEURL`: https://emailworkz.co

6. Click "Create Web Service"

### Step 3: Update DNS

Point emailworkz.co to Render:

```
Type: CNAME
Name: @
Value: emailworkz.onrender.com
TTL: 3600
```

### Step 4: Configure Custom Domain in Render

1. In Render dashboard, go to your service
2. Settings → Custom Domains
3. Add: emailworkz.co
4. Render will provision an SSL certificate

## Local Testing

```bash
docker-compose up -d
```

Visit: http://localhost

## Troubleshooting

**404 on Pages Settings:**
- Fixed in wp-config.php (dynamic WP_HOME/WP_SITEURL detection)

**Database Connection Issues:**
- Verify DB_HOST, DB_USER, DB_PASSWORD in environment variables
- Ensure MySQL is accessible from Render's network

**SSL Certificate:**
- Render handles this automatically after DNS points to their CNAME
