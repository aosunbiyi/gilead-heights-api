<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';

authenticate();

$id = (int) ($_GET['id'] ?? 0);

$data = getRequestBody();

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        errorResponse(
            'User not found',
            404
        );
    }

    $firstName = trim(
        $data['first_name']
        ?? $user['first_name']
    );

    $lastName = trim(
        $data['last_name']
        ?? $user['last_name']
    );

    $email = trim(
        $data['email']
        ?? $user['email']
    );

    $role = trim(
        $data['role']
        ?? $user['role']
    );

    $status = trim(
        $data['status']
        ?? $user['status']
    );

    if (!filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )) {
        errorResponse(
            'Valid email is required'
        );
    }

    $check = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        AND id != ?
    ");

    $check->execute([
        $email,
        $id
    ]);

    if ($check->fetch()) {
        errorResponse(
            'Email already exists'
        );
    }

    if ($id === 1) {
        $role = 'super_admin';
        $status = 'active';
    }

    $update = $pdo->prepare("
        UPDATE users
        SET
            first_name = ?,
            last_name = ?,
            email = ?,
            role = ?,
            status = ?
        WHERE id = ?
    ");

    $update->execute([
        $firstName,
        $lastName,
        $email,
        $role,
        $status,
        $id
    ]);

    successResponse(
        null,
        'User updated successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}