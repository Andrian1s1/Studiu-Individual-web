<?php

namespace App\Http\Controllers;

use App\Models\Articol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ArticolController extends Controller
{
    public function __construct()
    {
        // Any authenticated user can create/store articles; only admins can edit/delete
        $this->middleware('auth')->only(['create', 'store']);
        $this->middleware(\App\Http\Middleware\IsAdmin::class)->only([
            'edit', 'update', 'destroy', 'sterge'
        ]);
    }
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

    // Create the articol as before
    $articol = Articol::create($request->all());

    // If the user is authenticated, also create a corresponding event in the XAMPP MySQL DB
    if (Auth::check()) {
        DB::connection('mysql')->table('events')->insert([
            'title' => $request->input('titlu'),
            'description' => $request->input('continut'),
            // set a valid date to satisfy NOT NULL constraint on the `events.date` column
            'date' => now()->toDateString(),
            'location' => $request->input('autor'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return redirect()->route('articole.index')
        ->with('success', 'Articol adăugat cu succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Articol $articol)
    {
        return view('articole.show', compact('articol'));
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
