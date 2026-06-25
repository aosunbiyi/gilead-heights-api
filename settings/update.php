<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';

authenticate();

$data = getRequestBody();

$company_name =
    trim($data['company_name'] ?? '');

$phones =
    json_encode($data['phones'] ?? []);

$emails =
    json_encode($data['emails'] ?? []);

$addresses =
    json_encode($data['addresses'] ?? []);

$social_links =
    json_encode($data['social_links'] ?? []);

$seo_settings =
    json_encode($data['seo_settings'] ?? []);

$hero_settings =
    json_encode($data['hero_settings'] ?? []);

$logo =
    trim($data['logo'] ?? '');

$favicon =
    trim($data['favicon'] ?? '');

if (empty($company_name)) {
    errorResponse(
        'Company name is required'
    );
}

try {

    $exists = $pdo->query("
        SELECT id
        FROM settings
        WHERE id = 1
    ");

    if (!$exists->fetch()) {

        $insert = $pdo->prepare("
            INSERT INTO settings (
                id,
                company_name,
                phones,
                emails,
                addresses,
                social_links,
                seo_settings,
                hero_settings,
                logo,
                favicon
            )
            VALUES (
                1, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $insert->execute([
            $company_name,
            $phones,
            $emails,
            $addresses,
            $social_links,
            $seo_settings,
            $hero_settings,
            $logo,
            $favicon
        ]);

    } else {

        $update = $pdo->prepare("
            UPDATE settings
            SET
                company_name = ?,
                phones = ?,
                emails = ?,
                addresses = ?,
                social_links = ?,
                seo_settings = ?,
                hero_settings = ?,
                logo = ?,
                favicon = ?
            WHERE id = 1
        ");

        $update->execute([
            $company_name,
            $phones,
            $emails,
            $addresses,
            $social_links,
            $seo_settings,
            $hero_settings,
            $logo,
            $favicon
        ]);
    }

    successResponse(
        null,
        'Settings updated successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}