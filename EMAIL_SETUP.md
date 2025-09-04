# Email Setup Instructions

## PHPMailer with Outlook Configuration

### 1. Update Password
Edit `email-config.php` and replace `YOUR_OUTLOOK_PASSWORD` with your actual Outlook password.

### 2. Outlook SMTP Settings
- **SMTP Server:** smtp-mail.outlook.com
- **Port:** 587
- **Security:** TLS
- **Username:** manodayahire7@outlook.com
- **Password:** [Your Outlook Password]

### 3. Enable App Passwords (Recommended)
1. Go to Outlook.com → Security settings
2. Enable 2-factor authentication
3. Generate an App Password
4. Use the App Password instead of your regular password

### 4. Test Email
- Subscribe to newsletter on homepage
- Check if thank you email is received
- Use admin panel to send test newsletters

### 5. Troubleshooting
- Ensure XAMPP has internet connection
- Check Outlook security settings
- Verify SMTP credentials are correct
- Enable "Less secure app access" if needed

## Files Modified:
- `newsletter-subscribe.php` - Uses PHPMailer
- `admin/newsletter.php` - Uses PHPMailer
- `email-config.php` - SMTP configuration
- `lib/PHPMailer.php` - Email class