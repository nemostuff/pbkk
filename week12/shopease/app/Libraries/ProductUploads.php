<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Catalog;
use InvalidArgumentException;
use RuntimeException;

class ProductUploads
{
    private const DIRECTORY = FCPATH . 'uploads/products/';
    private const EXTENSIONS = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
    ];

    public function validate(array $files): array
    {
        $uploads = [];
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                throw new InvalidArgumentException('Pilih gambar melalui kolom Gambar Produk.');
            }
            if ($file->getError() !== UPLOAD_ERR_NO_FILE) {
                $uploads[] = $file;
            }
        }

        $limit = config(Catalog::class)->imagesPerUpload;
        if (count($uploads) > $limit) {
            throw new InvalidArgumentException("Maksimal {$limit} gambar per unggahan.");
        }

        foreach ($uploads as $index => $file) {
            $label = 'Gambar ' . ($index + 1);
            if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                || $file->getSize() > 2 * 1024 * 1024) {
                throw new InvalidArgumentException("{$label} melebihi batas 2 MB.");
            }
            if (! $file->isValid() || $file->hasMoved()) {
                throw new InvalidArgumentException("{$label} gagal diunggah. Pilih ulang file.");
            }
            $mime = $file->getMimeType();
            $info = @getimagesize($file->getTempName());
            if (! in_array(strtolower($file->getClientExtension()), self::EXTENSIONS[$mime] ?? [], true)
                || ($info['mime'] ?? null) !== $mime) {
                throw new InvalidArgumentException("{$label} harus berupa gambar JPG, PNG, atau WebP yang valid.");
            }
        }

        return $uploads;
    }

    public function move(UploadedFile $file): string
    {
        if (! is_dir(self::DIRECTORY) && ! mkdir(self::DIRECTORY, 0755, true) && ! is_dir(self::DIRECTORY)) {
            throw new RuntimeException('Direktori gambar tidak dapat dibuat.');
        }
        $extension = self::EXTENSIONS[$file->getMimeType()][0];
        $file->move(self::DIRECTORY, bin2hex(random_bytes(16)) . '.' . $extension);

        return $file->getName();
    }

    public static function isUploadName(string $image): bool
    {
        return preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $image) === 1;
    }

    public function remove(string $image): bool
    {
        if (! self::isUploadName($image)) {
            return true;
        }
        $path = self::DIRECTORY . $image;
        if (is_file($path) && ! @unlink($path) && is_file($path)) {
            log_message('error', 'Could not remove product upload {image}', ['image' => $image]);
            return false;
        }

        return true;
    }
}
