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
$category = trim($data['category'] ?? '');
$client_name = trim($data['client_name'] ?? '');
$location = trim($data['location'] ?? '');
$short_description = trim($data['short_description'] ?? '');
$description = trim($data['description'] ?? '');
$featured_image = trim($data['featured_image'] ?? '');
$status = trim($data['status'] ?? 'completed');

if (empty($title)) {
    errorResponse('Project title is required');
}

$slug = generateSlug($title);

try {

    $check = $pdo->prepare("
        SELECT id
        FROM projects
        WHERE slug = ?
    ");

    $check->execute([$slug]);

    if ($check->rowCount() > 0) {
        $slug .= '-' . time();
    }

    $stmt = $pdo->prepare("
        INSERT INTO projects (
            title,
            slug,
            category,
            client_name,
            location,
            short_description,
            description,
            featured_image,
            status
        )
        VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $title,
        $slug,
        $category,
        $client_name,
        $location,
        $short_description,
        $description,
        $featured_image,
        $status
    ]);

    successResponse([
        'id' => $pdo->lastInsertId(),
        'slug' => $slug
    ], 'Project created successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}