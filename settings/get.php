<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/response.php';

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM settings
        WHERE id = 1
    ");

    $stmt->execute();

    $settings = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$settings) {

        successResponse([
            'company_name' => '',
            'phones' => [],
            'emails' => [],
            'addresses' => [],
            'social_links' => new stdClass(),
            'seo_settings' => new stdClass(),
            'logo' => '',
            'favicon' => ''
        ]);
    }

    $settings['phones'] =
        json_decode($settings['phones'] ?? '[]', true);

    $settings['emails'] =
        json_decode($settings['emails'] ?? '[]', true);

    $settings['addresses'] =
        json_decode($settings['addresses'] ?? '[]', true);

    $settings['social_links'] =
        json_decode($settings['social_links'] ?? '{}', true);

    $settings['seo_settings'] =
        json_decode($settings['seo_settings'] ?? '{}', true);

    successResponse($settings);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}