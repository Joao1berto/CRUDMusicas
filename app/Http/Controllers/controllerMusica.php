<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Musica;
use Illuminate\Support\Facades\DB;

class controllerMusica extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dados = Musica::all();
        return view('exibirMusicas', compact('dados')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('novaMusica');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = new Musica();
        $dados->titulo = $request->input('titulo');
        $dados->artista = $request->input('artista');
        $dados->album = $request->input('album');
        $dados->ano = $request->input('ano');
        $dados->save();
        return redirect('/musicas')->with('success', 'Música cadastrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dados = Musica::find($id);
        if(isset($dados)){
            return view('editarMusica', compact('dados'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dados = Musica::find($id);
        if(isset($dados)){
            $dados->titulo = $request->input('titulo');
            $dados->artista = $request->input('artista');
            $dados->album = $request->input('album');
            $dados->ano = $request->input('ano');
            $dados->save();
            return redirect('/musicas')->with('success', 'Música atualizada com sucesso!');
        }
        return redirect('/musicas')->with('danger', 'Erro ao atualizar música.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dados = Musica::find($id);
        if(isset($dados)){
            $dados->delete();
            return redirect('/musicas')->with('success', 'Música apagada com sucesso!');
        }
        return redirect('/musicas')->with('danger', 'Erro ao apagar música.');
    }
}