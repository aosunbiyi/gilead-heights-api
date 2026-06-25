<?php

function successResponse($data = null, $message = 'Success', $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);

    exit;
}

function errorResponse($message = 'Error', $statusCode = 400)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => false,
        'message' => $message
    ]);

    exit;
}