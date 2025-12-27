<?php
// Test email sending
$to = "test@example.com";
$subject = "UroSmart Password Reset OTP - Test";
$message = "Hello,\n\n";
$message .= "Your password reset OTP is: 123456\n\n";
$message .= "This OTP will expire in 10 minutes.\n\n";
$message .= "If you didn't request this, please ignore this email.\n\n";
$message .= "Best regards,\nUroSmart Team";

$headers = "From: noreply@urosmart.com\r\n";
$headers .= "Reply-To: support@urosmart.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

echo "Testing email functionality...\n";
echo "To: $to\n";
echo "Subject: $subject\n";
echo "Message:\n$message\n";
echo "\nHeaders:\n$headers\n";

$result = mail($to, $subject, $message, $headers);

if ($result) {
    echo "\n✅ Email sent successfully!\n";
    echo "Note: On localhost, emails may not actually send unless you configure SMTP.\n";
    echo "Check your mail server logs or use a tool like MailHog for local testing.\n";
} else {
    echo "\n❌ Failed to send email.\n";
    echo "Make sure your PHP mail configuration is set up correctly.\n";
}
?>