@extends('layout')
@section('content')
<div class="d-flex justify-content-center pt-5 pb-5">
    <div class="card p-4 shadow-lg" style="max-width: 400px; width: 100%;">
        <h2 class="h4 card-title fw-bold mb-4 text-center text-secondary">Editar Música</h2>
        
        <form action="/musicas/{{$dados->id}}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="titulo" class="form-label text-dark fw-bold">Título:</label>
                <input type="text" name="titulo" value="{{$dados->titulo}}" 
                       class="form-control" 
                       placeholder="Digite o nome da música">
            </div>

            <div class="mb-3">
                <label for="artista" class="form-label text-dark fw-bold">Artista:</label>
                <input type="text" name="artista" value="{{$dados->artista}}" 
                       class="form-control" 
                       placeholder="Digite o nome do artista">
            </div>

            <div class="mb-3">
                <label for="album" class="form-label text-dark fw-bold">Álbum:</label>
                <input type="text" name="album" value="{{$dados->album}}" 
                       class="form-control" 
                       placeholder="Digite o nome do álbum">
            </div>

            <div class="mb-4">
                <label for="ano" class="form-label text-dark fw-bold">Ano:</label>
                <input type="number" name="ano" value="{{$dados->ano}}" 
                       class="form-control" 
                       placeholder="Digite o ano de lançamento">
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="submit" class="btn btn-primary fw-bold flex-fill me-2">
                    Salvar
                </button>
                
                <button type="button" onclick="window.location.href='{{route('indexMusicas')}}';" class="btn btn-secondary fw-bold flex-fill ms-2">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
