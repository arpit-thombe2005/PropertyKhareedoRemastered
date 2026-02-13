# PropertyKhareedo

## Overview
PropertyKhareedo is a web application designed for property listing, searching, and related functionalities such as EMI/Rent calculation, profile management, and offers display. It includes both frontend (HTML, CSS, JavaScript, JQuery) and backend (PHP) components, along with database connectivity.

## Project Structure
```
PropertyKhareedo/
    about.css, about.html, about.js        # Information about the website
    button.css                             # Common button styles
    calculate-emi-rent.html                # EMI and Rent calculation page
    db.php                                 # Database connection script
    *.log                                  # Debug and error log files
    dropdown.css                           # Dropdown menu styling
    emi-rent.css, emi-rent.js              # EMI/Rent page design and functionality
    forgot-password.php                    # Password reset initiation
    gallery.html, gallery.js               # Property gallery
    homepage.css, homepage.html, homepage.js # Landing homepage
    index.php, index.js                    # User Registration Scripts
    landingpage.css, landingpage.html      # Landing page styling and structure
    login.js, login.php                    # User login scripts
    map.css, map.js                        # Map-related functionality
    modal-forms.css, modal.js              # Modal forms design and control
    offers.html, offers.js                 # Offers and deals page
    profile.php                            # User profile page
    property-search.*                      # Search functionality for properties
    reset-password.php                     # Password reset processing
    script.js                              # General JavaScript utilities
    Styles.css                             # General stylesheet
    testing.php                            # Test script for development
    images/                                # Image assets for the site
    PHPMailer/                             # Email sending library with configs and translations
```

## Features
- **Property Search** with filters
- **User Authentication** (Login, Forgot Password, Reset Password)
- **EMI & Rent Calculator**
- **Offers & Gallery**
- **Interactive Map**
- **Responsive Design**
- **Email Notifications** (via PHPMailer)

## Requirements
- PHP 8.2 or higher
- Neon PostgreSQL Database (or any PostgreSQL 12+)
- Web server (Apache/Nginx) or Docker
- PostgreSQL PHP extension (pdo_pgsql)

## Database Setup

### Local Development
1. Create a Neon PostgreSQL database at [neon.tech](https://neon.tech)
2. Copy `.env.example` to `.env` and update with your database credentials
3. Run the migration script `migrate_to_neon.sql` in your Neon SQL Editor
4. (Optional) If migrating from Azure SQL, run `migrate_data.php` once

### Production Deployment
See `DEPLOYMENT.md` for detailed instructions on deploying to Koyeb.

## Setup Instructions

### Local Development
1. Clone or extract the repository into your web server directory
2. Copy `.env.example` to `.env` and configure:
   - Database credentials (Neon PostgreSQL)
   - Email/SMTP settings
   - Application URL
3. Run `migrate_to_neon.sql` in your Neon database to create tables
4. Ensure PHP PostgreSQL extension is installed:
   ```bash
   # Ubuntu/Debian
   sudo apt-get install php-pgsql
   
   # macOS (Homebrew)
   brew install php-pgsql
   ```
5. Access the site via `http://localhost/PropertyKhareedo/`

### Docker Development
```bash
cd PropertyKhareedo
docker build -t propertykhareedo .
docker run -p 8080:80 --env-file .env propertykhareedo
```

## Deployment

This application is configured for deployment on **Koyeb** with **Neon PostgreSQL**. 

**Quick Start:**
1. See `DEPLOYMENT.md` for complete deployment instructions
2. Push code to GitHub
3. Connect repository to Koyeb
4. Configure environment variables in Koyeb dashboard
5. Deploy!

## Project Files

### Database & Configuration
- `db.php` - PostgreSQL database connection
- `migrate_to_neon.sql` - Database schema creation script
- `migrate_data.php` - Data migration script (Azure SQL → Neon)
- `.env.example` - Environment variables template
- `Dockerfile` - Docker configuration for deployment
- `koyeb.yaml` - Koyeb deployment configuration

### Deployment Files
- `DEPLOYMENT.md` - Complete deployment guide
- `.htaccess` - Apache configuration
- `.dockerignore` - Docker ignore patterns

## Notes
- Log files in the root directory (`*.log`) help debug issues
- Images are stored in the `images/` folder
- PHPMailer library is included for email functionality
- Environment variables are used for all sensitive configuration
- Never commit `.env` file to version control
