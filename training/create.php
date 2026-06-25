<?php

require_once '../config/cors.php';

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
    errorResponse('Training title is required');
}

$slug = generateSlug($title);

$duration = trim($data['duration'] ?? '');
$price = (float)($data['price'] ?? 0);

$short_description =
    trim($data['short_description'] ?? '');

$description =
    trim($data['description'] ?? '');

$featured_image =
    trim($data['featured_image'] ?? '');

$status =
    trim($data['status'] ?? 'active');

try {

    $check = $pdo->prepare("
        SELECT id
        FROM trainings
        WHERE slug = ?
    ");

    $check->execute([$slug]);

    if ($check->fetch()) {
        $slug .= '-' . time();
    }

    $stmt = $pdo->prepare("
        INSERT INTO trainings (
            title,
            slug,
            duration,
            price,
            short_description,
            description,
            featured_image,
            status
        )
        VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $title,
        $slug,
        $duration,
        $price,
        $short_description,
        $description,
        $featured_image,
        $status
    ]);

    successResponse([
        'id' => $pdo->lastInsertId(),
        'slug' => $slug
    ], 'Training created successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}