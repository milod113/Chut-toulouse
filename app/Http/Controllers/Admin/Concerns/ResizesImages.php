<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;

/**
 * Réduit les photos envoyées. Le fichier réécrit ne contient plus les métadonnées
 * de l’appareil (position GPS comprise).
 */
trait ResizesImages
{
    /** Une photo envoyée : format, poids et taille acceptés. */
    private const IMAGE_RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'];

    private function resizeImage(UploadedFile $file, int $maximum = 1600): UploadedFile
    {
        ini_set('memory_limit', '512M');

        $image = imagecreatefromstring($file->getContent());

        if ($image === false) {
            return $file;
        }

        $image = match ($this->orientation($file)) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        $ratio = min(1, $maximum / max(imagesx($image), imagesy($image)));
        $width = max(1, (int) round(imagesx($image) * $ratio));
        $height = max(1, (int) round(imagesy($image) * $ratio));
        $canvas = imagecreatetruecolor($width, $height);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        $path = tempnam(sys_get_temp_dir(), 'photo');
        imagejpeg($canvas, $path, 84);

        return new UploadedFile($path, pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).'.jpg', 'image/jpeg', null, true);
    }

    /**
     * Sens de prise de vue inscrit dans un JPEG (balise EXIF 0x0112), 1 par défaut.
     */
    private function orientation(UploadedFile $file): int
    {
        $header = (string) file_get_contents($file->getRealPath(), false, null, 0, 131072);
        $start = strpos($header, "Exif\0\0");

        if ($start === false) {
            return 1;
        }

        $tiff = substr($header, $start + 6);
        $little = str_starts_with($tiff, 'II');
        $short = fn (int $at): int => strlen($tiff) >= $at + 2 ? unpack($little ? 'v' : 'n', $tiff, $at)[1] : 0;
        $long = fn (int $at): int => strlen($tiff) >= $at + 4 ? unpack($little ? 'V' : 'N', $tiff, $at)[1] : 0;
        $directory = $long(4);

        for ($index = 0, $count = $short($directory); $index < min($count, 100); $index++) {
            $entry = $directory + 2 + $index * 12;

            if ($short($entry) === 0x0112) {
                return $short($entry + 8);
            }
        }

        return 1;
    }
}
