<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';
require_once '../helpers/slug.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    errorResponse('Invalid project ID');
}

$data = getRequestBody();

try {

    // Check if project exists
    $checkStmt = $pdo->prepare("
        SELECT *
        FROM projects
        WHERE id = ?
    ");

    $checkStmt->execute([$id]);

    $existingProject = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$existingProject) {
        errorResponse('Project not found', 404);
    }

    $title = trim($data['title'] ?? $existingProject['title']);
    $category = trim($data['category'] ?? $existingProject['category']);
    $client_name = trim($data['client_name'] ?? $existingProject['client_name']);
    $location = trim($data['location'] ?? $existingProject['location']);
    $short_description = trim($data['short_description'] ?? $existingProject['short_description']);
    $description = trim($data['description'] ?? $existingProject['description']);
    $featured_image = trim($data['featured_image'] ?? $existingProject['featured_image']);
    $status = trim($data['status'] ?? $existingProject['status']);
    $completion_date = $data['completion_date'] ?? $existingProject['completion_date'];

    if (empty($title)) {
        errorResponse('Project title is required');
    }

    $slug = generateSlug($title);

    // Ensure slug is unique
    $slugCheck = $pdo->prepare("
        SELECT id
        FROM projects
        WHERE slug = ?
        AND id != ?
    ");

    $slugCheck->execute([$slug, $id]);

    if ($slugCheck->rowCount() > 0) {
        $slug .= '-' . time();
    }

    $stmt = $pdo->prepare("
        UPDATE projects
        SET
            title = ?,
            slug = ?,
            category = ?,
            client_name = ?,
            location = ?,
            short_description = ?,
            description = ?,
            featured_image = ?,
            status = ?,
            completion_date = ?
        WHERE id = ?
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
        $status,
        $completion_date,
        $id
    ]);

    successResponse([
        'id' => $id,
        'slug' => $slug
    ], 'Project updated successfully');

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}