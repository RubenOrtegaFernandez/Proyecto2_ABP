<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControladorLeerArchivos
{
    public function analizar(Request $archiuFormulari){
        $archivo = $archiuFormulari->file('archivoFormulario');
        $apertura = $archivo ? fopen($archivo->getRealPath(), 'r') : false;
        $resultado = [];

        if ($apertura === false){
            $resultado = ['error' => 'Error abriendo el archivo, asegúrese de usar el formato correcto.'];
        } else {
            $numeroLinea = 1;

            while (($linea = fgets($apertura)) !== false){
                $resultado['linea'.$numeroLinea] = rtrim($linea, "\r\n");
                $numeroLinea++;
            }

            fclose($apertura);
        }

        return response()->json($resultado);
    }
}
