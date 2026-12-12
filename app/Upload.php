<?php
class Upload
{
    public static function image(array $file, string $directory, string $prefix): ?string
    {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowed, true)) throw new InvalidArgumentException('Format gambar tidak didukung');
        if (!is_dir($directory)) mkdir($directory, 0777, true);
        $filename = $prefix . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $filename)) {
            throw new RuntimeException('Gagal mengunggah foto');
        }
        return $filename;
    }
}
