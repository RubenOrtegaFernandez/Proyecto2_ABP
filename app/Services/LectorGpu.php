<?php

namespace App\Services;

class LectorGpu
{
    public function llegir(string $ruta): array
    {
        $files = [];

        $contingut = file_get_contents($ruta);
        $contingut = mb_convert_encoding($contingut, 'UTF-8', 'ISO-8859-1');

        foreach (preg_split('/\r\n|\n|\r/', $contingut) as $linia) {
            if (trim($linia) !== '') {
                $files[] = str_getcsv($linia, ',', '"', '');
            }
        }

        return $files;
    }
}