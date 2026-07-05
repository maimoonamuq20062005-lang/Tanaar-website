# Email Setup Guide for Order Notifications

## Overview
Your application is already configured to send order confirmation emails. Emails are sent:
1. **When order is placed** (OrderController) - to the customer's email
2. **When payment is processed** (PaymentController) - to the customer's email

## Current Implementation
- ✅ Email functionality is implemented
- ✅ Email template is ready (`resources/views/emails/order-confirmation.blade.php`)
- ✅ Error handling is in place (won't fail if email fails)

## How to Configure Email

### Option 1: Using Gmail SMTP (Recommended for Testing)

1. **Enable 2-Step Verification** on your Gmail account
2. **Generate App Password**:
   - Go to Google Account → Security → 2-Step Verification → App passwords
   - Create an app password for "Mail"
   - Copy the 16-character password

3. **Update your `.env` file**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

4. **Clear config cache**:
```bash
php artisan config:clear
```

### Option 2: Using Mailtrap (Recommended for Development)

1. **Sign up** at [mailtrap.io](https://mailtrap.io) (free account available)
2. **Get your credentials** from Mailtrap inbox settings
3. **Update your `.env` file**:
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

4. **Clear config cache**:
```bash
php artisan config:clear
```

### Option 3: Using Log Driver (Default - For Testing Only)

This saves emails to log files instead of sending them:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@tanaar.com
MAIL_FROM_NAME="Tanaar"
```

**To view logged emails:**
```bash
# Check Laravel log file
tail -f storage/logs/laravel.log
```

### Option 4: Using Other SMTP Providers

For **Outlook/Hotmail**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

For **Yahoo**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mail.yahoo.com
MAIL_PORT=587
MAIL_USERNAME=your-email@yahoo.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

## Testing Email Configuration

### Test 1: Check Configuration
```bash
php artisan tinker
```
Then run:
```php
config('mail')
```

### Test 2: Send Test Email
Create a test route or use tinker:
```php
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;
use App\Models\Order;

// Get a test order
$order = Order::first();
Mail::to('your-test-email@gmail.com')->send(new OrderConfirmation($order));
```

### Test 3: Place a Test Order
1. Login to your application
2. Add items to cart
3. Complete checkout
4. Process payment
5. Check your email inbox (or Mailtrap inbox)

## Email Flow

### When Order is Placed:
1. User completes checkout
2. Order is created with status "pending"
3. Email is sent to `$order->user->email` (customer's email)
4. User is redirected to payment page

### When Payment is Processed:
1. User completes payment form
2. Order status changes to "processing"
3. Email is sent to `$order->user->email` (customer's email)
4. User is redirected to order confirmation page

## Troubleshooting

### Email Not Sending?

1. **Check `.env` file** - Make sure all MAIL_ variables are set correctly
2. **Clear config cache**: `php artisan config:clear`
3. **Check Laravel logs**: `storage/logs/laravel.log`
4. **Verify credentials** - Test SMTP credentials are correct
5. **Check firewall** - Some servers block SMTP ports

### Common Errors:

**"Connection timeout"**
- Check MAIL_HOST and MAIL_PORT
- Verify firewall allows SMTP connections

**"Authentication failed"**
- For Gmail: Use App Password, not regular password
- Verify MAIL_USERNAME and MAIL_PASSWORD

**"Email sent but not received"**
- Check spam folder
- Verify MAIL_FROM_ADDRESS is valid
- For Mailtrap: Check Mailtrap inbox, not your email

## Production Setup

For production, consider:
- **SendGrid** (free tier: 100 emails/day)
- **Mailgun** (free tier: 5,000 emails/month)
- **Amazon SES** (very affordable)
- **Postmark** (great deliverability)

Update your `.env` with production credentials and use queue for better performance:
```bash
php artisan queue:work
```

## Current Email Template

The email includes:
- Order ID and date
- Customer name
- Order items with prices
- Total amount
- Shipping address
- Order status
- "What's next" information

Template location: `resources/views/emails/order-confirmation.blade.php`


