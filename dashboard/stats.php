<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

try {

    $projects = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM projects
        ")
        ->fetch()['total'];

    $services = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM services
        ")
        ->fetch()['total'];

    $trainings = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM trainings
        ")
        ->fetch()['total'];

    $users = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM users
        ")
        ->fetch()['total'];

    $activeUsers = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM users
            WHERE status='active'
        ")
        ->fetch()['total'];

    $messages = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM contact_messages
        ")
        ->fetch()['total'];

    $unreadMessages = $pdo
        ->query("
            SELECT COUNT(*) total
            FROM contact_messages
            WHERE is_read = 0
        ")
        ->fetch()['total'];

    $recentProjects = $pdo
        ->query("
            SELECT
                id,
                title,
                created_at
            FROM projects
            ORDER BY id DESC
            LIMIT 5
        ")
        ->fetchAll(PDO::FETCH_ASSOC);

    $recentMessages = $pdo
        ->query("
            SELECT
                id,
                name,
                subject,
                created_at
            FROM contact_messages
            ORDER BY id DESC
            LIMIT 5
        ")
        ->fetchAll(PDO::FETCH_ASSOC);

    successResponse([
        'stats' => [
            'projects' => (int)$projects,
            'services' => (int)$services,
            'trainings' => (int)$trainings,
            'users' => (int)$users,
            'active_users' => (int)$activeUsers,
            'messages' => (int)$messages,
            'unread_messages' => (int)$unreadMessages,
        ],

        'recent_projects' =>
            $recentProjects,

        'recent_messages' =>
            $recentMessages,
    ]);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}