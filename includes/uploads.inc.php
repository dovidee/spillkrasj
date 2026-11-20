<?php
const UPLOAD_DIR = DATA_DIR . "\\vedlegg";
const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
const MAX_IMAGE_SIDE = 4096;
const SCREENSHOT_MAX_SIDE = 1280;
const PROFILE_PICTURE_MAX_SIDE = 500;

const ATTACHMENT_TYPES = [
    "dmp" => "krasjrapport",
    "png" => "skjermbilde",
    "jpg" => "skjermbilde",
    "jpeg" => "skjermbilde",
];

const DOWNLOAD_TYPES = [
    "dmp" => "application/octet-stream",
    "png" => "image/png",
    "jpg" => "image/jpeg",
];

function uploadExtension(array $file): string {
    return strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
}

function uploadErrors(mixed $file): array {
    if (!is_array($file) || !is_int($file["error"] ?? null)
        || !is_string($file["name"] ?? null)
        || !is_string($file["tmp_name"] ?? null)
        || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return ["Velg en fil å laste opp."];
    }

    if ($file["error"] === UPLOAD_ERR_INI_SIZE
        || $file["error"] === UPLOAD_ERR_FORM_SIZE
        || $file["size"] > MAX_UPLOAD_BYTES) {
        return ["Filen kan ikke være større enn 2 MB."];
    }

    if ($file["error"] !== UPLOAD_ERR_OK
        || !is_uploaded_file($file["tmp_name"])) {
        return ["Filen ble ikke lastet opp. Prøv igjen."];
    }

    if (!array_key_exists(uploadExtension($file), ATTACHMENT_TYPES)) {
        return ["Bare .dmp, .png, .jpg og .jpeg kan lastes opp."];
    }

    return [];
}

function createUploadDir(): bool {
    return is_dir(UPLOAD_DIR) || mkdir(UPLOAD_DIR, recursive: true);
}

function saveCrashDump(string $tmpPath): string|false {
    $fileName = bin2hex(random_bytes(16)) . ".dmp";

    if (!createUploadDir()
        || !move_uploaded_file($tmpPath, UPLOAD_DIR . "\\" . $fileName)) {
        return false;
    }

    return $fileName;
}

function saveResizedImage(
    string $sourcePath,
    string $extension,
    int $maxSide
): string|false {
    $size = @getimagesize($sourcePath);

    if ($size === false || $size[0] > MAX_IMAGE_SIDE
        || $size[1] > MAX_IMAGE_SIDE) {
        return false;
    }

    if ($extension === "png") {
        $source = @imagecreatefrompng($sourcePath);
    } else {
        $source = @imagecreatefromjpeg($sourcePath);
    }

    if ($source === false) {
        return false;
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $scale = min(1, $maxSide / max($width, $height));
    $newWidth = max(1, (int) round($width * $scale));
    $newHeight = max(1, (int) round($height * $scale));

    $target = imagecreatetruecolor($newWidth, $newHeight);

    if ($extension === "png") {
        imagealphablending($target, false);
        imagesavealpha($target, true);
    }

    imagecopyresampled(
        $target, $source,
        0, 0, 0, 0,
        $newWidth, $newHeight, $width, $height
    );

    if (!createUploadDir()) {
        return false;
    }

    if ($extension === "png") {
        $fileName = bin2hex(random_bytes(16)) . ".png";
        imagepng($target, UPLOAD_DIR . "\\" . $fileName, 9);
    } else {
        $fileName = bin2hex(random_bytes(16)) . ".jpg";
        imagejpeg($target, UPLOAD_DIR . "\\" . $fileName, 80);
    }

    $savedPath = UPLOAD_DIR . "\\" . $fileName;

    if (!is_file($savedPath) || filesize($savedPath) === 0) {
        return false;
    }

    return $fileName;
}
