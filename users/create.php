<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';

authenticate();

$data = getRequestBody();

$firstName = trim($data['first_name'] ?? '');
$lastName = trim($data['last_name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$role = $data['role'] ?? 'editor';

if (empty($firstName)) {
    errorResponse('First name is required');
}

if (empty($lastName)) {
    errorResponse('Last name is required');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    errorResponse('Valid email is required');
}

if (strlen($password) < 6) {
    errorResponse('Password must be at least 6 characters');
}

try {

    $check = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email = ?
    ");

    $check->execute([$email]);

    if ($check->fetch()) {
        errorResponse('Email already exists');
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_BCRYPT
    );

    $stmt = $pdo->prepare("
        INSERT INTO users (
            first_name,
            last_name,
            email,
            password,
            role
        )
        VALUES (
            ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $hashedPassword,
        $role
    ]);

    successResponse([
        'id' => $pdo->lastInsertId()
    ], 'User created successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}