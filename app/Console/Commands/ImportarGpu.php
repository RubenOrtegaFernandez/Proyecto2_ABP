<?php

namespace App\Console\Commands;

use App\Services\LectorGpu;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportarGpu extends Command
{
    protected $signature = 'importar:gpu';

    protected $description = 'Importa els fitxers TXT de GPU a la base de dades';

    private const PSEUDO_GRUPS = ['REUNIÓ', 'GESTIÓ', 'COORD', 'GUÀRDIA', 'AT ALUMNAT'];

   public function handle(LectorGpu $lector): int
    {
        $ruta = database_path('data/gpu/');
        $horari = $lector->llegir($ruta . 'GPU001.TXT');
        $grups = $lector->llegir($ruta . 'GPU003.TXT');
        $profes = $lector->llegir($ruta . 'GPU004.TXT');
        

        $this->importarFranges($horari);
        $this->importarAules($horari);
        $this->importarGrups($grups);
        $this->importarProfessores($profes);
        $this->importarEtapes();
        $idCurs = $this->importarCurs();
        $this->importarAsignatures($horari);
        $this->importarHoraris($horari, $idCurs);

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

    private function importarAules(array $horari): void
    {
        $noms = [];

        foreach ($horari as $fila) {
            $nom = trim($fila[4]);
            if ($nom !== '') {
                $noms[$nom] = true;
            }
        }

        foreach (array_keys($noms) as $nom) {
            $existeix = DB::table('aules')->where('nom_aula', $nom)->exists();
            if (!$existeix) {
                DB::table('aules')->insert(['nom_aula' => $nom]);
            }
        }

        $this->info(count($noms) . ' aules importades');
    }

    private function importarGrups(array $grups): void
    {
        $total = 0;    

        foreach ($grups as $fila) {
            $codi = trim($fila[0]);
            if (in_array($codi, self::PSEUDO_GRUPS, true)){
                continue;
            }

            DB::table('grups')->insertOrIgnore([
                'codi_grup' => trim($fila[0]),
                'nom_grup' => trim($fila[1]),
            ]);
            $total++;
        }
        
        $this->info(count($grups) . ' grups importats');
    }

    private function importarProfessores (array $profes):void
    {
        $total = 0;
        foreach ($profes as $fila){
            $codi = trim($fila[0]);
            $nom = trim($fila[35]);
            
            if ($codi === '?'){
                continue;
            }

            if ($nom === ''){
                $nom = $codi;
            }

            DB::table('profesors')->insertOrIgnore([
                'codi_prof' => $codi,
                'nom_prof' => $nom,
            ]);
            $total++;
        }
        $this->info($total . ' professors importats');
    }

    private function imortarEtapes():void
    {
        foreach (['ESO', 'Batxillerat', 'Cicles Formatius', 'PFI'] as $nom){
            $existeix = DB::table('etapes_educatives')->where('nom_etapa', $nom)->exists();
            if (!$existeix){
                DB::table('etapes_educatives')->insert(['nom_etapa' => $nom]);
            }
        }
    }

   
}