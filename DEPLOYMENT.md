# Deployment Guide for PropertyKhareedo on Koyeb

This guide will walk you through deploying PropertyKhareedo to Koyeb with Neon PostgreSQL database.

## Prerequisites

1. A [Neon](https://neon.tech) account (free tier available)
2. A [Koyeb](https://www.koyeb.com) account (free tier available)
3. A GitHub account (for Git-based deployment)
4. Your project code ready

## Step 1: Set Up Neon Database

### 1.1 Create a Neon Account and Project

1. Go to [https://neon.tech](https://neon.tech) and sign up
2. Create a new project
3. Copy your connection string from the Neon dashboard
   - It will look like: `postgresql://username:password@host.neon.tech:5432/database?sslmode=require`
   - You can find it in the "Connection Details" section

### 1.2 Create Database Tables

1. In your Neon dashboard, go to the SQL Editor
2. Copy and paste the contents of `migrate_to_neon.sql`
3. Execute the script to create the `users` and `Properties` tables
4. Verify tables are created successfully

### 1.3 (Optional) Migrate Existing Data

If you have existing data in Azure SQL Database:

1. Export data from Azure SQL Database to CSV files
2. Use Neon's SQL Editor or a database client to import the data:

```sql
-- Example for users table
COPY users(Fname, Mname, Lname, email, username, password_hash, gender, phone, altPhone)
FROM '/path/to/users.csv' WITH CSV HEADER;

-- Example for Properties table
COPY Properties(city, p_type, p_name, price_lakhs, image_url, p_address, p_status)
FROM '/path/to/properties.csv' WITH CSV HEADER;
```

Alternatively, use a tool like `pgLoader` or write a migration script to transfer data.

## Step 2: Prepare Your Code for Deployment

### 2.1 Update Environment Variables

1. Copy `env.example` to `.env` (for local testing)
2. Update `DATABASE_URL` with your Neon connection string:
   ```
   DATABASE_URL=postgresql://username:password@host.neon.tech:5432/database?sslmode=require
   ```
3. **Important**: Never commit `.env` to Git (it should be in `.gitignore`)

### 2.2 Update Email Configuration

1. Update `forgot-password.php` with your email settings
2. For Gmail, you'll need an App Password:
   - Go to Google Account settings
   - Enable 2-Step Verification
   - Generate an App Password
   - Use this password in your SMTP configuration

### 2.3 Update Reset URL

In `forgot-password.php`, update the reset URL to your Koyeb domain:

```php
$resetUrl = 'https://your-app-name.koyeb.app/homepage.html?token=' . urlencode($token);
```

## Step 3: Deploy to Koyeb

### 3.1 Push Code to GitHub

1. Initialize Git repository (if not already done):
   ```bash
   git init
   git add .
   git commit -m "Initial commit - Ready for Koyeb deployment"
   ```

2. Create a GitHub repository and push:
   ```bash
   git remote add origin https://github.com/yourusername/propertykhareedo.git
   git branch -M main
   git push -u origin main
   ```

### 3.2 Deploy on Koyeb

#### Option A: Using Koyeb Dashboard

1. Go to [Koyeb Dashboard](https://app.koyeb.com)
2. Click **"Create App"**
3. Select **"GitHub"** as the source
4. Authorize Koyeb to access your GitHub account
5. Select your repository: `propertykhareedo`
6. Select branch: `main`
7. Configure build:
   - **Build Type**: Dockerfile
   - **Dockerfile Path**: `PropertyKhareedo/Dockerfile`
   - **Working Directory**: `PropertyKhareedo`
8. Configure environment variables:
   - Click **"Environment Variables"**
   - Add the following variables:
     ```
     DATABASE_URL=postgresql://username:password@host.neon.tech:5432/database?sslmode=require (mark as secret)
     APP_URL=https://your-app-name.koyeb.app
     SMTP_HOST=smtp.gmail.com
     SMTP_PORT=587
     SMTP_USER=your-email@gmail.com
     SMTP_PASS=your-app-password (mark as secret)
     SMTP_FROM_EMAIL=no-reply@propertykhareedo.com
     SMTP_FROM_NAME=PropertyKhareedo
     ```
   - **Important**: Mark `DATABASE_URL` as a secret since it contains your password
9. Click **"Deploy"**

#### Option B: Using Koyeb CLI

1. Install Koyeb CLI:
   ```bash
   # macOS/Linux
   curl -fsSL https://cli.koyeb.com/install.sh | sh
   
   # Windows (using PowerShell)
   iwr https://cli.koyeb.com/install.ps1 -useb | iex
   ```

2. Login to Koyeb:
   ```bash
   koyeb login
   ```

3. Create the app:
   ```bash
   koyeb app create propertykhareedo
   ```

4. Create a service:
   ```bash
   koyeb service create propertykhareedo \
     --app propertykhareedo \
     --git github/yourusername/propertykhareedo \
     --git-branch main \
     --git-build-command "cd PropertyKhareedo && docker build -t propertykhareedo ." \
     --ports 80:http \
     --env-secret DATABASE_URL="postgresql://username:password@host.neon.tech:5432/database?sslmode=require"
   ```

### 3.3 Configure Secrets

For sensitive values (passwords, API keys):

1. In Koyeb Dashboard, go to your app
2. Navigate to **"Secrets"**
3. Create secrets for:
   - `DATABASE_URL` (contains your full database connection string)
   - `SMTP_PASS`
4. When adding environment variables, mark sensitive ones as "Secret" in the Koyeb dashboard

## Step 4: Verify Deployment

1. Wait for the deployment to complete (usually 2-5 minutes)
2. Visit your app URL: `https://your-app-name.koyeb.app`
3. Test the following:
   - Homepage loads correctly
   - User registration
   - User login
   - Property search
   - Password reset functionality

## Step 5: Monitor and Troubleshoot

### View Logs

1. In Koyeb Dashboard, go to your app
2. Click on **"Logs"** tab
3. Monitor for any errors

### Common Issues

1. **Database Connection Errors**:
   - Verify `DATABASE_URL` connection string is correct
   - Check if Neon allows connections from Koyeb IPs
   - Ensure database is running
   - Verify connection string format: `postgresql://user:password@host:port/database?sslmode=require`

2. **Build Failures**:
   - Check Dockerfile syntax
   - Verify all files are committed to Git
   - Check build logs in Koyeb dashboard

3. **Application Errors**:
   - Check application logs
   - Verify environment variables are set correctly
   - Test database connection manually

## Step 6: Custom Domain (Optional)

1. In Koyeb Dashboard, go to your app
2. Navigate to **"Domains"**
3. Add your custom domain
4. Update DNS records as instructed
5. Update `APP_URL` environment variable

## Maintenance

### Updating the Application

1. Make changes to your code
2. Commit and push to GitHub:
   ```bash
   git add .
   git commit -m "Your update message"
   git push
   ```
3. Koyeb will automatically detect changes and redeploy

### Database Backups

1. Neon provides automatic backups
2. You can also create manual backups from Neon dashboard
3. Export data using:
   ```bash
   pg_dump -h your-neon-host -U username -d neondb > backup.sql
   ```

## Support

- [Koyeb Documentation](https://www.koyeb.com/docs)
- [Neon Documentation](https://neon.tech/docs)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)

## Notes

- The free tier of Koyeb may have limitations on build time and resources
- Neon free tier includes 0.5 GB storage and 1 project
- Consider upgrading plans for production use
- Always use environment variables for sensitive data
- Keep your `.env` file out of version control

