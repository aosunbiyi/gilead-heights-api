<?php

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../config/jwt.php';
require_once '../vendor/autoload.php';

use Firebase\JWT\JWT;

$data = json_decode(
    file_get_contents('php://input'),
    true
);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE email = ?"
);

$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'User not found'
    ]);

    exit;
}

if (
    !password_verify(
        $password,
        $user['password']
    )
) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid password'
    ]);

    exit;
}

$payload = [

    'iss' => $JWT_ISSUER,

    'iat' => time(),

    'exp' => time() + $JWT_EXPIRATION,

    'id' => $user['id'],

    'email' => $user['email'],

    'role' => $user['role']
];

$pdo->prepare("
    UPDATE users
    SET last_login = NOW()
    WHERE id = ?
")->execute([$user['id']]);

$token = JWT::encode(
    $payload,
    $JWT_SECRET,
    'HS256'
);

echo json_encode([
    'success' => true,
    'token' => $token,
    'user' => [
        'id' => $user['id'],
        'first_name' => $user['first_name'],
        'last_name' => $user['last_name'],
        'fullname' => $user['first_name'] . ' ' . $user['last_name'],
        'email' => $user['email'],
        'role' => $user['role']
    ]
]);