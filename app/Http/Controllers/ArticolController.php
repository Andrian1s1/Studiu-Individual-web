<?php

namespace App\Http\Controllers;

use App\Models\Articol;
use Illuminate\Http\Request;

class ArticolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articole = Articol::all();
    return view('articole.index', compact('articole'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articole.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'titlu' => 'required|max:255',
        'continut' => 'required',
        'autor' => 'required'
    ]);

    Articol::create($request->all());

    return redirect()->route('articole.index')
        ->with('success', 'Articol adăugat cu succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Articol $articol)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Articol $articol)
    {
        return view('articole.edit', compact('articol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Articol $articol)
    {
         $request->validate([
        'titlu' => 'required|max:255',
        'continut' => 'required',
        'autor' => 'required'
    ]);

    $articol->update($request->all());

    return redirect()->route('articole.index')
        ->with('success', 'Articol actualizat!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Articol $articol)
    {
          $articol->delete();

    return redirect()->route('articole.index')
        ->with('success', 'Articol șters!');
    }

    /**
     * Quick delete via GET for local/dev convenience.
     */
    public function sterge(Articol $articol)
    {
        $articol->delete();

        return redirect()->route('articole.index')
            ->with('success', 'Articol șters!');
    }
}
