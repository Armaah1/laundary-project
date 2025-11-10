# FreshFold Laundry Contact Form System

A complete contact form system with PHP backend, MySQL database, and admin panel for managing customer inquiries.

## Features

- ✅ Functional contact form with AJAX submission
- ✅ Email notifications to admin
- ✅ MySQL database storage
- ✅ Admin panel to view and manage messages
- ✅ CSRF protection
- ✅ Input validation and sanitization
- ✅ Responsive design
- ✅ Status tracking (new, read, replied)

## Setup Instructions

### 1. Database Setup

1. **Create MySQL Database:**
   ```sql
   -- Run the database.sql file in your MySQL server
   mysql -u root -p < database.sql
   ```

2. **Or manually create the database:**
   - Create a database named `freshfold_laundry`
   - Import the `database.sql` file

### 2. Configuration

1. **Update Database Settings:**
   - Open `config.php`
   - Update the database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'freshfold_laundry');
     define('DB_USER', 'your_mysql_username');
     define('DB_PASS', 'your_mysql_password');
     ```

2. **Update Email Settings:**
   - Change the admin email in `config.php`:
     ```php
     define('ADMIN_EMAIL', 'your-email@example.com');
     ```

### 3. Server Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- PHP extensions: PDO, PDO_MySQL

### 4. File Structure

```
your-project/
├── contact.html          # Contact page with form
├── process_contact.php   # Form processing script
├── config.php           # Database and email configuration
├── admin.php            # Admin panel
├── database.sql         # Database structure
├── stylesheet.css       # Main stylesheet
├── images/              # Image assets
└── README.md           # This file
```

### 5. Testing the System

1. **Test Contact Form:**
   - Visit `contact.html` in your browser
   - Fill out and submit the form
   - Check that you receive an email notification

2. **Access Admin Panel:**
   - Visit `admin.php` in your browser
   - Login with:
     - Username: `admin`
     - Password: `admin123`

### 6. Security Considerations

1. **Change Default Admin Password:**
   - Edit `admin.php` and change the default credentials
   - Consider implementing proper password hashing

2. **Update CSRF Secret:**
   - Change the CSRF token secret in `config.php`

3. **Secure Database:**
   - Use a dedicated database user with limited permissions
   - Enable SSL for database connections if possible

### 7. Customization

1. **Email Templates:**
   - Modify the email function in `config.php`
   - Add HTML email templates for better formatting

2. **Form Fields:**
   - Add/remove fields in `contact.html`
   - Update validation in `process_contact.php`

3. **Styling:**
   - Customize CSS in `contact.html` and `admin.php`
   - Match your brand colors and design

### 8. Troubleshooting

**Common Issues:**

1. **Database Connection Error:**
   - Check database credentials in `config.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Email Not Sending:**
   - Check server mail configuration
   - Verify admin email address
   - Check server logs for errors

3. **Form Not Submitting:**
   - Check browser console for JavaScript errors
   - Verify PHP error logs
   - Ensure all files have correct permissions

### 9. Maintenance

1. **Regular Backups:**
   - Backup the `contacts` table regularly
   - Export database structure and data

2. **Monitor Logs:**
   - Check PHP error logs
   - Monitor email delivery status

3. **Update Security:**
   - Keep PHP and MySQL updated
   - Regularly change admin passwords

## Support

For technical support or customization requests, contact your developer.

## License

This system is created for FreshFold Laundry. All rights reserved. 