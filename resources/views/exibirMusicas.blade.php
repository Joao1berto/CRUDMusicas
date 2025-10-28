@extends("layout")
@section("content")
<div class="container my-4">

    @if(session()->get('danger'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong class="me-2">Erro!</strong>
            <span>{{ session()->get('danger') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session()->get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong class="me-2">Sucesso!</strong>
            <span>{{ session()->get('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <h5 class="card-header h4 fw-bold text-dark border-bottom">Avaliação de Músicas</h5>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            ID
                        </th>
                        <th class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            Título
                        </th>
                        <th class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            Artista
                        </th>
                        <th class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            Álbum
                        </th>
                        <th class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            Ano
                        </th>
                        <th colspan="2" class="px-3 py-3 text-uppercase fw-bold text-secondary" scope="col">
                            Ações
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dados as $item)
                    <tr>
                        <td class="px-3 py-3 text-dark">
                            {{ $item->id }}
                        </td>
                        <td class="px-3 py-3 text-dark">
                            {{ $item->titulo }}
                        </td>
                        <td class="px-3 py-3 text-dark">
                            {{ $item->artista }}
                        </td>
                        <td class="px-3 py-3 text-dark">
                            {{ $item->album }}
                        </td>
                        <td class="px-3 py-3 text-dark">
                            {{ $item->ano }}
                        </td>
                        <td class="px-3 py-3">
                            <a href="/musicas/editar/{{$item->id}}" class="text-primary text-decoration-none fw-semibold">
                                Editar
                            </a>
                        </td>
                        <td class="px-3 py-3">
                            <a href="/musicas/apagar/{{$item->id}}" onclick="return confirm('Tem certeza?');" class="text-danger text-decoration-none fw-semibold">
                                Excluir
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
