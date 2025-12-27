<?php
// Enhanced signup.php with detailed logging
require_once '../../db_connect.php';

// Enable error logging
error_log("=== SIGNUP REQUEST RECEIVED ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("Request URI: " . $_SERVER['REQUEST_URI']);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$rawInput = file_get_contents("php://input");
error_log("Raw Input: " . $rawInput);

$data = json_decode($rawInput, true);
error_log("Parsed Data: " . print_r($data, true));

// Validate fields
if (!isset($data['phone_number']) || !isset($data['email']) || !isset($data['password'])) {
    error_log("ERROR: Missing required fields");
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

$phone = $data['phone_number'];
$email = $data['email'];
$password = $data['password'];

error_log("Phone: $phone, Email: $email");

// Validate phone (10 digits)
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    error_log("ERROR: Invalid phone number");
    http_response_code(400);
    echo json_encode(['error' => 'Phone number must be exactly 10 digits']);
    exit;
}

// Validate email (@gmail.com)
if (!str_ends_with($email, '@gmail.com')) {
    error_log("ERROR: Invalid email domain");
    http_response_code(400);
    echo json_encode(['error' => 'Only @gmail.com email addresses are allowed']);
    exit;
}

try {
    // Check if duplicate
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone_number = ?");
    $stmt->execute([$email, $phone]);

    if ($stmt->fetch()) {
        error_log("ERROR: Duplicate user found");
        http_response_code(409);
        echo json_encode(['error' => 'User with this email or phone already exists']);
        exit;
    }

    // Create user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    error_log("Password hashed successfully");

    $stmt = $pdo->prepare("INSERT INTO users (phone_number, email, password_hash) VALUES (?, ?, ?)");
    $result = $stmt->execute([$phone, $email, $hash]);

    error_log("Insert result: " . ($result ? 'SUCCESS' : 'FAILED'));

    $userId = $pdo->lastInsertId();
    error_log("New User ID: $userId");

    // Generate simple token (base64 of urosmart:userid)
    $token = base64_encode('urosmart:' . $userId);

    // Format response to match existing Python API
    $response = [
        'message' => 'User created successfully',
        'user' => [
            'id' => (int) $userId,
            'phone_number' => $phone,
            'email' => $email,
            'created_at' => date('c')
        ],
        'access_token' => $token
    ];

    error_log("SUCCESS: User created, sending response");
    http_response_code(201);
    echo json_encode($response);

} catch (PDOException $e) {
    error_log("DATABASE ERROR: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>