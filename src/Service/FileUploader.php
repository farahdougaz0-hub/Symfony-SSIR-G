<?php

namespace App\Service;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileUploader
{
    public function __construct(private string $targetDirectory) {}

    public function upload(UploadedFile $file): string
    {
        // Nom aléatoire + extension déduite du VRAI type MIME (jamais celle choisie par l'utilisateur)
        $fileName = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
        $file->move($this->targetDirectory, $fileName);

        return $fileName;
    }

    public function remove(?string $fileName): void
    {
        if ($fileName) {
            (new Filesystem())->remove($this->targetDirectory . '/' . basename($fileName));
        }
    }
}
