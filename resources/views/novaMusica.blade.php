@extends('layout')
@section('content')
<div class="d-flex justify-content-center pt-5 pb-5"> 
    <div class="card p-4 shadow-lg" style="max-width: 400px; width: 100%;">
        <h2 class="h4 card-title fw-bold mb-4 text-center text-secondary">Adicionar Nova Música</h2>
        
        <form action="{{ route('gravarNovaMusica') }}" method='POST'>
            @csrf
            
            <div class="mb-3">
                <label for='titulo' class="form-label text-dark fw-bold">Título:</label>
                <input name='titulo' type="text" class="form-control" placeholder="Digite o nome da música" required>
            </div>

            <div class="mb-3">
                <label for='artista' class="form-label text-dark fw-bold">Artista:</label>
                <input name='artista' type="text" class="form-control" placeholder="Digite o nome do artista" required>
            </div>

            <div class="mb-3">
                <label for='album' class="form-label text-dark fw-bold">Álbum:</label>
                <input name='album' type="text" class="form-control" placeholder="Digite o nome do album">
            </div>

            <div class="mb-4">
                <label for='ano' class="form-label text-dark fw-bold">Ano:</label>
                <input name='ano' type="number" class="form-control" placeholder="Digite o ano de lançamento">
            </div>

            <button type='submit' class="btn btn-primary btn-lg w-100 fw-bold">
                Adicionar
            </button>
        </form>

    </div>
</div>
@endsection
