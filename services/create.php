<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';
require_once '../helpers/slug.php';

authenticate();

$data = getRequestBody();

$title = trim($data['title'] ?? '');

if (empty($title)) {
    errorResponse('Service title is required');
}

$slug = generateSlug($title);

$short_description =
    trim($data['short_description'] ?? '');

$description =
    trim($data['description'] ?? '');

$icon =
    trim($data['icon'] ?? '');

$featured_image =
    trim($data['featured_image'] ?? '');

$status =
    trim($data['status'] ?? 'active');

try {

    $check = $pdo->prepare("
        SELECT id
        FROM services
        WHERE slug = ?
    ");

    $check->execute([$slug]);

    if ($check->fetch()) {
        $slug .= '-' . time();
    }

    $stmt = $pdo->prepare("
        INSERT INTO services (
            title,
            slug,
            short_description,
            description,
            icon,
            featured_image,
            status
        )
        VALUES (
            ?, ?, ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $title,
        $slug,
        $short_description,
        $description,
        $icon,
        $featured_image,
        $status
    ]);

    successResponse([
        'id' => $pdo->lastInsertId(),
        'slug' => $slug
    ], 'Service created successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}