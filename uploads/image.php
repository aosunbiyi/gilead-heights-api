<?php

header("Content-Type: application/json");

require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

if (!isset($_FILES['image'])) {
    errorResponse('No file uploaded');
}

$file = $_FILES['image'];

$allowedTypes = [
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/jpg',
    'image/x-icon',
    'image/vnd.microsoft.icon',
    'image/svg+xml',
];

if (!in_array($file['type'], $allowedTypes)) {
    errorResponse('Invalid image type');
}

$maxSize = 5 * 1024 * 1024;

if ($file['size'] > $maxSize) {
    errorResponse('Image exceeds 5MB limit');
}

$folder =
    $_POST['folder']
    ?? 'projects';

$uploadPath =
    __DIR__
    . '/../../uploads/'
    . $folder
    . '/';

if (!file_exists($uploadPath)) {
    mkdir(
        $uploadPath,
        0777,
        true
    );
}

/*
|--------------------------------------------------------------------------
| ICO & SVG
|--------------------------------------------------------------------------
|
| Store original file.
|
*/

if (
    $file['type'] === 'image/x-icon'
    || $file['type'] === 'image/vnd.microsoft.icon'
    || $file['type'] === 'image/svg+xml'
) {

    $extension =
        pathinfo(
            $file['name'],
            PATHINFO_EXTENSION
        );

    $fileName =
        uniqid()
        . '_'
        . time()
        . '.'
        . strtolower(
            $extension
        );

    $destination =
        $uploadPath
        . $fileName;

    if (
        !move_uploaded_file(
            $file['tmp_name'],
            $destination
        )
    ) {
        errorResponse(
            'Failed to upload file',
            500
        );
    }

    successResponse([
        'url' =>
            'https://gileadhicl.com.ng/uploads/'
            . $folder
            . '/'
            . $fileName
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Raster Images
|--------------------------------------------------------------------------
*/

function createImageResource(
    string $filePath,
    string $mimeType
) {

    switch ($mimeType) {

        case 'image/jpeg':
        case 'image/jpg':
            return imagecreatefromjpeg(
                $filePath
            );

        case 'image/png':
            return imagecreatefrompng(
                $filePath
            );

        case 'image/webp':
            return imagecreatefromwebp(
                $filePath
            );

        default:
            return false;
    }
}

$image =
    createImageResource(
        $file['tmp_name'],
        $file['type']
    );

if (!$image) {
    errorResponse(
        'Unable to process image',
        500
    );
}

$originalWidth =
    imagesx($image);

$originalHeight =
    imagesy($image);

$maxWidth = 1600;

if ($originalWidth > $maxWidth) {

    $newWidth =
        $maxWidth;

    $newHeight =
        (int)(
            ($originalHeight * $newWidth)
            / $originalWidth
        );

} else {

    $newWidth =
        $originalWidth;

    $newHeight =
        $originalHeight;
}

$resizedImage =
    imagecreatetruecolor(
        $newWidth,
        $newHeight
    );

imagecopyresampled(
    $resizedImage,
    $image,
    0,
    0,
    0,
    0,
    $newWidth,
    $newHeight,
    $originalWidth,
    $originalHeight
);

$fileName =
    uniqid()
    . '_'
    . time()
    . '.webp';

$destination =
    $uploadPath
    . $fileName;

if (
    !imagewebp(
        $resizedImage,
        $destination,
        80
    )
) {
    errorResponse(
        'Failed to save image',
        500
    );
}

imagedestroy($image);
imagedestroy($resizedImage);

successResponse([
    'url' =>
        'https://gileadhicl.com.ng/uploads/'
        . $folder
        . '/'
        . $fileName
]);