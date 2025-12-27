<?php
// Debug script to check user data
require_once 'db_connect.php';

$phoneNumber = "1234567890";

$stmt = $pdo->prepare("SELECT id, phone_number, email FROM users WHERE phone_number = ?");
$stmt->execute([$phoneNumber]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "User found:\n";
    echo "ID: " . $user['id'] . "\n";
    echo "Phone: " . $user['phone_number'] . "\n";
    echo "Email: " . $user['email'] . "\n";
} else {
    echo "No user found with phone number: $phoneNumber\n";
}

// Also check if password was updated
$stmt = $pdo->prepare("SELECT password_hash, reset_token, reset_token_expires FROM users WHERE phone_number = ?");
$stmt->execute([$phoneNumber]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "\nPassword hash: " . substr($user['password_hash'], 0, 20) . "...\n";
    echo "Reset token: " . ($user['reset_token'] ?? 'NULL') . "\n";
    echo "Reset expires: " . ($user['reset_token_expires'] ?? 'NULL') . "\n";

    // Test if new password is correct
    if (password_verify('newpass123', $user['password_hash'])) {
        echo "\n✅ Password 'newpass123' is CORRECT!\n";
    } else {
        echo "\n❌ Password 'newpass123' does NOT match!\n";
    }
}
?>