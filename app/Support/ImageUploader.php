<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Menyimpan foto upload dalam ukuran yang sudah dikecilkan.
 *
 * Foto 2-5 MB dari HP diperkecil (sisi terpanjang maksimal $maxSide px) dan
 * disimpan sebagai WebP (atau JPEG kalau server tidak mendukung WebP).
 * Kalau ekstensi GD tidak ada atau fotonya gagal diproses, file asli disimpan apa adanya
 * supaya upload tidak pernah gagal gara-gara proses pengecilan.
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $directory, int $maxSide = 1600, int $quality = 82): string
    {
        $path = static::resizeAndStore($file, $directory, $maxSide, $quality);

        return $path ?? $file->store($directory, 'public');
    }

    private static function resizeAndStore(UploadedFile $file, string $directory, int $maxSide, int $quality): ?string
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        try {
            $source = $file->getRealPath();
            $info = @getimagesize($source);
            if (! $info || $info[0] < 1 || $info[1] < 1) {
                return null;
            }

            // Cegah foto super besar menghabiskan memori server (lebar x tinggi)
            if ($info[0] * $info[1] > 40_000_000) {
                return null;
            }

            $image = @imagecreatefromstring((string) file_get_contents($source));
            if (! $image) {
                return null;
            }

            // Putar sesuai orientasi kamera HP (EXIF), khusus JPEG
            if (($info[2] ?? null) === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                $exif = @exif_read_data($source);
                $rotate = match ($exif['Orientation'] ?? 1) {
                    3 => 180,
                    6 => -90,
                    8 => 90,
                    default => 0,
                };
                if ($rotate !== 0) {
                    $rotated = imagerotate($image, $rotate, 0);
                    if ($rotated) {
                        $image = $rotated;
                    }
                }
            }

            $width = imagesx($image);
            $height = imagesy($image);
            $scale = min(1, $maxSide / max($width, $height));

            if ($scale < 1) {
                $image = imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)), IMG_BICUBIC) ?: $image;
            }

            imagealphablending($image, false);
            imagesavealpha($image, true);

            $useWebp = function_exists('imagewebp');
            $extension = $useWebp ? 'webp' : 'jpg';

            ob_start();
            if ($useWebp) {
                imagewebp($image, null, $quality);
            } else {
                // JPEG tidak mendukung transparan: taruh di atas latar putih
                $flat = imagecreatetruecolor(imagesx($image), imagesy($image));
                imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
                imagecopy($flat, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                imagejpeg($flat, null, $quality);
            }
            $binary = ob_get_clean();

            if (! $binary) {
                return null;
            }

            $path = trim($directory, '/').'/'.Str::random(40).'.'.$extension;
            Storage::disk('public')->put($path, $binary);

            return $path;
        } catch (Throwable) {
            if (ob_get_level() > 0) {
                @ob_end_clean();
            }

            return null;
        }
    }
}
