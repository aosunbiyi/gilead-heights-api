<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';

$data = getRequestBody();

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');
$subject = trim($data['subject'] ?? '');
$message = trim($data['message'] ?? '');

if (empty($name)) {
    errorResponse('Name is required');
}

if (empty($email)) {
    errorResponse('Email is required');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    errorResponse('Invalid email address');
}

if (empty($message)) {
    errorResponse('Message is required');
}

try {

    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (
            name,
            email,
            phone,
            subject,
            message
        )
        VALUES (
            ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $name,
        $email,
        $phone,
        $subject,
        $message
    ]);

    successResponse([
        'id' => $pdo->lastInsertId()
    ], 'Message sent successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}