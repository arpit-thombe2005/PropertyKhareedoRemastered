# Quick Start Guide - PropertyKhareedo

## 🚀 Quick Deployment Steps

### 1. Set Up Neon Database (5 minutes)

1. Go to [neon.tech](https://neon.tech) and create a free account
2. Create a new project
3. Copy your connection string from the Neon dashboard
   - It will look like: `postgresql://username:password@host.neon.tech:5432/database?sslmode=require`
   - You can find it in the "Connection Details" section
4. In the SQL Editor, run the contents of `migrate_to_neon.sql`

### 2. Prepare Your Code

1. **Update environment variables:**
   ```bash
   cp env.example .env
   # Edit .env and set DATABASE_URL with your Neon connection string
   # DATABASE_URL=postgresql://username:password@host.neon.tech:5432/database?sslmode=require
   ```

2. **Update email settings in `.env`:**
   - For Gmail: Create an App Password (not your regular password)
   - Update `SMTP_USER` and `SMTP_PASS`

3. **Update reset URL in `forgot-password.php`:**
   - After deployment, update the `APP_URL` in `.env` with your Koyeb URL

### 3. Deploy to Koyeb (10 minutes)

#### Option A: Using Koyeb Dashboard (Recommended)

1. **Push to GitHub:**
   ```bash
   git init
   git add .
   git commit -m "Ready for deployment"
   git remote add origin https://github.com/yourusername/propertykhareedo.git
   git push -u origin main
   ```

2. **Deploy on Koyeb:**
   - Go to [app.koyeb.com](https://app.koyeb.com)
   - Click "Create App"
   - Select "GitHub" → Choose your repository
   - Build settings:
     - Build Type: **Dockerfile**
     - Dockerfile Path: `PropertyKhareedo/Dockerfile`
     - Working Directory: `PropertyKhareedo`
   - Add Environment Variables:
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
   - Click "Deploy"

3. **Wait for deployment** (2-5 minutes)

4. **Test your app:**
   - Visit your Koyeb URL
   - Test registration, login, and property search

#### Option B: Using Koyeb CLI

```bash
# Install Koyeb CLI
curl -fsSL https://cli.koyeb.com/install.sh | sh

# Login
koyeb login

# Create app
koyeb app create propertykhareedo

# Deploy
koyeb service create propertykhareedo \
  --app propertykhareedo \
  --git github/yourusername/propertykhareedo \
  --git-branch main \
  --ports 80:http \
  --env-secret DATABASE_URL="postgresql://username:password@host.neon.tech:5432/database?sslmode=require"
```

### 4. Migrate Existing Data (If Applicable)

If you have existing data in Azure SQL Database:

1. Update `migrate_data.php` with your Azure SQL credentials
2. Run locally (requires sqlsrv extension):
   ```bash
   php migrate_data.php
   ```
3. Verify data in Neon dashboard
4. Delete `migrate_data.php` after migration

## ✅ Verification Checklist

- [ ] Neon database created and tables migrated
- [ ] Environment variables configured
- [ ] Code pushed to GitHub
- [ ] Koyeb app deployed successfully
- [ ] Homepage loads correctly
- [ ] User registration works
- [ ] User login works
- [ ] Property search works
- [ ] Password reset email sends (check spam folder)

## 🔧 Troubleshooting

### Database Connection Issues
- Verify `DATABASE_URL` connection string is correct
- Check if Neon allows connections from Koyeb IPs
- Ensure database is running
- Verify connection string format: `postgresql://user:password@host:port/database?sslmode=require`

### Build Failures
- Check Dockerfile syntax
- Verify all files are committed
- Check build logs in Koyeb dashboard

### Application Errors
- Check application logs in Koyeb dashboard
- Verify all environment variables are set
- Test database connection manually

## 📚 Need More Help?

- See `DEPLOYMENT.md` for detailed instructions
- Check Koyeb logs: Dashboard → Your App → Logs
- Check Neon logs: Neon Dashboard → Logs

## 🔐 Security Notes

- Never commit `.env` file
- Use Koyeb secrets for sensitive values
- Keep your database credentials secure
- Use strong passwords
- Enable 2FA on your accounts

