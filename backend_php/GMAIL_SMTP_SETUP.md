---
# Gmail SMTP Setup for UroSmart OTP Emails

## Step 1: Create Gmail App Password

1. Go to your Google Account: https://myaccount.google.com/
2. Click on **Security** (left sidebar)
3. Enable **2-Step Verification** if not already enabled
4. Search for "App passwords" or go to: https://myaccount.google.com/apppasswords
5. Click **Select app** → Choose "Mail"
6. Click **Select device** → Choose "Other" → Type "UroSmart"
7. Click **Generate**
8. **Copy the 16-character password** (it will look like: `abcd efgh ijkl mnop`)

---

## Step 2: Install SMTP Library for PHP

Run these commands:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/urosmart
curl -sS https://getcomposer.org/installer | /Applications/XAMPP/bin/php
/Applications/XAMPP/bin/php composer.phar require phpmailer/phpmailer
```

---

## Step 3: Create Email Helper

Copy this file to your backend:

```bash
cp /Users/vyaspolice/Documents/new-urosmart/backend_php/email_helper.php /Applications/XAMPP/xamppfiles/htdocs/urosmart/
```

---

## Step 4: Update Forgot Password

Copy the updated file:

```bash
cp /Users/vyaspolice/Documents/new-urosmart/backend_php/api/auth/forgot-password.php /Applications/XAMPP/xamppfiles/htdocs/urosmart/api/auth/
```

---

## Step 5: Test It!

1. Use forgot password in the app
2. Check your email inbox for the OTP
3. The OTP will arrive from your Gmail account

---

## Email Configuration

Update these in `email_helper.php`:
- `SMTP_USERNAME`: Your Gmail address (e.g., `yourname@gmail.com`)
- `SMTP_PASSWORD`: The 16-character app password from Step 1
- `FROM_EMAIL`: Your Gmail address
- `FROM_NAME`: "UroSmart Team"
