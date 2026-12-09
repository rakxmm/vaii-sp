<?php

namespace App\Helpers;

use App\Configuration;
use Framework\Http\UploadedFile;

/**
 * Class Photo
 * Upload, check and delete of bottle photos. Files are stored in public/uploads under a random name.
 *
 * @package App\Helpers
 */
class Photo
{
    // Largest allowed photo: 10 MB (the PHP limit in docker/php/uploads.ini must be at least this big)
    public const MAX_SIZE = 10 * 1024 * 1024;

    // Allowed image types and the file extension used for each of them
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * True when the user chose a file in the form (an empty file field is not an upload).
     */
    public static function isSent(?UploadedFile $file): bool
    {
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Checks the uploaded file. Returns an error message, or null when the file is OK.
     */
    public static function check(UploadedFile $file): ?string
    {
        if (!$file->isOk()) {
            return 'The photo could not be uploaded (it may be too large).';
        }
        if ($file->getSize() > self::MAX_SIZE) {
            return 'The photo can have at most 10 MB.';
        }
        // The real type is read from the file content, not from its name, so a renamed .php file is not accepted
        $info = getimagesize($file->getFileTempPath());
        if ($info === false || !isset(self::TYPES[$info['mime']])) {
            return 'The photo must be a JPG, PNG or WEBP image.';
        }
        return null;
    }

    /**
     * Moves the checked file to public/uploads as e.g. bottle-12.jpg and returns that name.
     */
    public static function store(UploadedFile $file, int $bottleId): string
    {
        $mime = getimagesize($file->getFileTempPath())['mime']; // mime - filetype
        $name = 'bottle-' . $bottleId . '.' . self::TYPES[$mime];
        $file->store(self::directory() . $name);
        return $name;
    }

    /**
     * Deletes the photo file, if there is one.
     */
    public static function delete(?string $name): void
    {
        if ($name !== null && is_file(self::directory() . $name)) {
            unlink(self::directory() . $name);
        }
    }

    /**
     * Address of the photo for the <img> tag. A new photo of the same bottle has the same name, so the time of the
     * last change is added (?1734567890); otherwise the browser could keep showing the old photo from its cache.
     */
    public static function url(string $name): string
    {
        return Configuration::UPLOAD_URL . $name . '?' . filemtime(self::directory() . $name);
    }

    private static function directory(): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . Configuration::UPLOAD_DIR;
    }
}
