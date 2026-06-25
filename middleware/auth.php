<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/jwt.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Authenticate JWT token.
 *
 * @return object
 */
function authenticate()
{
    global $JWT_SECRET;

    $headers = getallheaders();

    $authHeader =
        $headers['Authorization']
        ?? $headers['authorization']
        ?? '';

    if (
        !preg_match(
            '/Bearer\s(\S+)/',
            $authHeader,
            $matches
        )
    ) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Token missing'
        ]);

        exit;
    }

    $token = $matches[1];

    try {

        $decoded = JWT::decode(
            $token,
            new Key(
                $JWT_SECRET,
                'HS256'
            )
        );

        return $decoded;

    } catch (Exception $e) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid token'
        ]);

        exit;
    }
}