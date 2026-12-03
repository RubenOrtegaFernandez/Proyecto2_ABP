@extends('layouts.PlantillaPagina')
@section('title', 'Inici')
@section('content')
    <form action="{{ route('txt.analizar') }} "method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="archivoFormulario" accept=".txt">
        <button type="submit">
            Analizar
        </button>
    </form>
@endsection