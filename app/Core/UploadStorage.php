<?php
declare(strict_types=1);
namespace App\Core;

final class UploadStorage
{
    private const MIME_TYPES = [
        'pdf' => ['application/pdf'],
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'doc' => ['application/msword', 'application/CDFV2', 'application/vnd.ms-office', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls' => ['application/vnd.ms-excel', 'application/CDFV2', 'application/vnd.ms-office', 'application/octet-stream'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        'csv' => ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel'],
    ];

    public static function store(array $file, ?int $incidentId = null): int
    {
        Auth::requireLogin();
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file((string) $file['tmp_name'])) throw new HttpException(422, 'The upload did not complete.');
        $actualSize = filesize((string) $file['tmp_name']);
        $maximum = (int) Config::get('uploads.max_bytes', 10485760);
        if (!is_int($actualSize) || $actualSize < 1) throw new HttpException(422, 'The uploaded file is empty.');
        if ($actualSize > $maximum) throw new HttpException(422, 'The file exceeds the upload limit.');
        $original = trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', '', basename((string) ($file['name'] ?? ''))));
        if ($original === '' || mb_strlen($original) > 255) throw new HttpException(422, 'The uploaded filename is invalid or too long.');
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = array_map('strtolower', (array) Config::get('uploads.allowed_extensions', []));
        if (!in_array($extension, $allowed, true) || !isset(self::MIME_TYPES[$extension])) throw new HttpException(422, 'This file type is not allowed.');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']) ?: 'application/octet-stream';
        if (!in_array($mime, self::MIME_TYPES[$extension], true)) throw new HttpException(422, 'The file contents do not match the selected file type.');
        self::verifySignature((string) $file['tmp_name'], $extension);
        $sha = hash_file('sha256', (string) $file['tmp_name']);
        if (!is_string($sha) || strlen($sha) !== 64) throw new \RuntimeException('The upload could not be verified.');
        $stored = date('Y/m') . '/' . bin2hex(random_bytes(24)) . '.' . $extension;
        $destination = ROOT_PATH . '/storage/uploads/' . $stored;
        if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0750, true)) throw new \RuntimeException('Upload storage is unavailable.');
        if (!move_uploaded_file((string) $file['tmp_name'], $destination)) throw new \RuntimeException('Could not store the upload.');
        @chmod($destination, 0640);
        try {
            $user = Auth::user();
            $stmt = Database::connection()->prepare('INSERT INTO uploads(organization_id,incident_id,uploaded_by,original_name,stored_name,mime_type,size_bytes,sha256,created_at) VALUES(?,?,?,?,?,?,?,?,NOW())');
            $stmt->execute([$user['organization_id'], $incidentId, $user['id'], $original, $stored, $mime, $actualSize, $sha]);
            $id = (int) Database::connection()->lastInsertId();
        } catch (\Throwable $error) {
            @unlink($destination);
            throw $error;
        }
        Audit::log('upload.created', 'upload', $id, ['name' => $original, 'mime' => $mime, 'size' => $actualSize, 'sha256' => $sha]);
        return $id;
    }

    private static function verifySignature(string $path, string $extension): void
    {
        if ($extension === 'pdf') {
            $handle = fopen($path, 'rb');
            $signature = $handle ? fread($handle, 5) : false;
            if ($handle) fclose($handle);
            if ($signature !== '%PDF-') throw new HttpException(422, 'The PDF signature is invalid.');
        }
        if (in_array($extension, ['png', 'jpg', 'jpeg'], true) && @getimagesize($path) === false) throw new HttpException(422, 'The image data is invalid.');
    }
}
