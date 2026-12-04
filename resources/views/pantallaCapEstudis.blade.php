@extends('layouts.PlantillaLogeado')
@section('title', 'Inici')
@section('content')
    <h1>HOLA! ERES CAP ESTUDIS<h1>
    <form action="{{ route('txt.analizar') }}" method="POST" enctype="multipart/form-data" class="w-4/5 bg-white rounded-2xl shadow-lg p-8">
        @csrf
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-green-900 mb-6">
                Analizar archivo TXT
            </h2>
            <label class="block text-green-900 font-semibold mb-2">Selecciona un archivo:</label>
            <input type="file" name="archivoFormulario" accept=".txt" class="w-full border border-green-200 rounded-xl p-3 text-green-900
            file:bg-green-200 file:text-green-900 file:border-0 file:rounded-lg file:px-4 file:py-2 file:mr-4 file:font-semibold hover:file:bg-green-300">
        </div>
        <button type="submit" class="bg-green-300 text-green-900 rounded-xl px-6 py-3 font-bold hover:bg-green-400 transition duration-200">Analizar</button>
    </form>
@endsection