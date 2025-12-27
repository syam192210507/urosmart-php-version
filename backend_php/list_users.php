<?php
require_once 'db_connect.php';

$stmt = $pdo->query("SELECT id, phone_number, email, created_at FROM users ORDER BY created_at DESC LIMIT 10");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total users: " . count($users) . "\n\n";
foreach ($users as $user) {
    echo "ID: " . $user['id'] . "\n";
    echo "Phone: " . $user['phone_number'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Created: " . $user['created_at'] . "\n";
    echo "---\n";
}
?>