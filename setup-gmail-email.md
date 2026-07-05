# Setup Gmail Email for Order Notifications

## Step 1: Get Gmail App Password

1. Go to your Google Account: https://myaccount.google.com/
2. Click on **Security** (left sidebar)
3. Enable **2-Step Verification** (if not already enabled)
4. After enabling 2-Step Verification, go back to Security
5. Scroll down and click on **App passwords**
6. Select **Mail** as the app
7. Select **Other (Custom name)** as device, enter "Laravel App"
8. Click **Generate**
9. **Copy the 16-character password** (you'll need this for .env)

## Step 2: Update .env File

Add these lines to your `.env` file (replace with your actual app password):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=moona20062005@gmail.com
MAIL_PASSWORD=your-16-character-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=moona20062005@gmail.com
MAIL_FROM_NAME="Tanaar"
```

**Important:** 
- Replace `your-16-character-app-password-here` with the actual app password from Step 1
- Do NOT use your regular Gmail password - it won't work!

## Step 3: Clear Config Cache

Run this command in your terminal:

```bash
php artisan config:clear
```

## Step 4: Test Email

After configuration, test by placing an order. The email will be sent to the customer's email address (the email they used to register).

## Troubleshooting

### If emails still don't send:

1. **Check Laravel logs**: `storage/logs/laravel.log`
2. **Verify app password**: Make sure you copied the full 16-character password
3. **Check 2-Step Verification**: Must be enabled to generate app passwords
4. **Test connection**: Run `php artisan tinker` and try:
   ```php
   Mail::raw('Test email', function($message) {
       $message->to('your-test-email@gmail.com')
                ->subject('Test');
   });
   ```

### Common Errors:

- **"Authentication failed"**: Wrong app password or 2-step verification not enabled
- **"Connection timeout"**: Firewall blocking port 587, try port 465 with SSL
- **"Could not authenticate"**: Make sure you're using App Password, not regular password


