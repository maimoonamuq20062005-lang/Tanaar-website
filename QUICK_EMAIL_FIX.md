# Quick Email Fix - Gmail Configuration

## Problem
Emails are not sending because mail driver is set to "log" instead of "smtp"

## Solution: Configure Gmail SMTP

### Step 1: Get Gmail App Password
1. Go to: https://myaccount.google.com/security
2. Enable **2-Step Verification** (if not enabled)
3. Go to **App passwords**
4. Select **Mail** → **Other (Custom name)** → Type "Laravel"
5. Click **Generate**
6. **Copy the 16-character password** (remove spaces if any)

### Step 2: Update .env File
Open your `.env` file and add/update these lines:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=moona20062005@gmail.com
MAIL_PASSWORD=YOUR_16_CHARACTER_APP_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=moona20062005@gmail.com
MAIL_FROM_NAME="Tanaar"
```

**Important:** 
- Replace `YOUR_16_CHARACTER_APP_PASSWORD` with the actual app password from Step 1
- Do NOT use your regular Gmail password

### Step 3: Clear Config Cache
```bash
php artisan config:clear
```

### Step 4: Test Email
After configuration, place a test order. The email will be sent to the customer's email address.

## Alternative: Use Mailtrap (For Testing)

If you want to test without configuring Gmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@tanaar.com
MAIL_FROM_NAME="Tanaar"
```

Sign up at https://mailtrap.io (free account)

## Check Current Configuration

Run this to see current settings:
```bash
php artisan config:show mail
```

## Troubleshooting

### If still not working:
1. Check `storage/logs/laravel.log` for errors
2. Verify app password is correct (16 characters)
3. Make sure 2-Step Verification is enabled
4. Try port 465 with SSL instead of 587 with TLS:
   ```env
   MAIL_PORT=465
   MAIL_ENCRYPTION=ssl
   ```


