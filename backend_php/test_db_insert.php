<?php
// Test script to verify database connectivity and insertion
require_once 'db_connect.php';

header('Content-Type: application/json');

try {
    // Test 1: Check if we can connect
    echo "Connection: OK\n";

    // Test 2: Try to insert a test user
    $testEmail = 'test_' . time() . '@gmail.com';
    $testPhone = '1234567890';
    $testPassword = password_hash('test123', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (phone_number, email, password_hash) VALUES (?, ?, ?)");
    $result = $stmt->execute([$testPhone, $testEmail, $testPassword]);

    if ($result) {
        $userId = $pdo->lastInsertId();
        echo "Insert: SUCCESS\n";
        echo "New User ID: $userId\n";

        // Verify we can read it back
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user) {
            echo "Read Back: SUCCESS\n";
            echo "Email: " . $user['email'] . "\n";
        } else {
            echo "Read Back: FAILED\n";
        }
    } else {
        echo "Insert: FAILED\n";
    }

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
}
?>