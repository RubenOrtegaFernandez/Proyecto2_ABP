<?php

namespace App\Console\Commands;

use App\Services\LectorGpu;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportarGpu extends Command
{
    protected $signature = 'importar:gpu';

    protected $description = 'Importa els fitxers TXT de GPU a la base de dades';

    public function handle(LectorGpu $lector): int
    {
        $ruta = database_path('data/gpu/');
        $horari = $lector->llegir($ruta . 'GPU001.TXT');

        $this->importarFranges($horari);

        return self::SUCCESS;
    }

    private function importarFranges(array $horari): void
    {
        $numeros = array_unique(array_column($horari, 6));
        sort($numeros, SORT_NUMERIC);

        foreach ($numeros as $num) {
            DB::table('franges_horaries')->insertOrIgnore([
                'num_franja' => (int) $num,
            ]);
        }

        $this->info(count($numeros) . ' franges importades');
    }
}