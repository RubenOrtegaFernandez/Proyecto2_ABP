<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControladorLeerArchivos
{
    public function analizar(Request $archiuFormulari){
        $formatos = ['txt', 'csv'];
        $archivo = $archiuFormulari->file('archivoFormulario');
        $resultado = [];
        $extension = strtolower($archivo->getClientOriginalExtension());

        if (!in_array($extension, $formatos)){
            $resultado = ['error' => 'Error abriendo el archivo, asegúrese de usar el formato correcto.'];
        } else {
            $numeroLinea = 1;
            $apertura = $archivo ? fopen($archivo->getRealPath(), 'r') : false;

            while (($linea = fgets($apertura)) !== false){
                $resultado['linea'.$numeroLinea] = rtrim($linea, "\r\n");
                $numeroLinea++;
            }

            fclose($apertura);
        }

        return response(
            '<pre>' . e(print_r($resultado, true)) . '</pre>'
        );
    }
}