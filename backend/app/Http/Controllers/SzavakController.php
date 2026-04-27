<?php

namespace App\Http\Controllers;

use App\Models\Szavak;
use Illuminate\Http\Request;

class SzavakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $szavaks = Szavak::all();

        return response()->json($szavaks);
    }
    public function indexwith()
    {
         $szavaks = Szavak::with('tema')->get();

        return response()->json($szavaks);
    }

    /**
     * Return words by tema id.
     */
    public function byTema($temaId)
    {
        try {
            // query by conventional foreign key name 'tema_id'
            $szavaks = Szavak::where('tema_id', $temaId)->get();

            return response()->json($szavaks);
        } catch (\Throwable $e) {
            // return error details so frontend can show the cause
            return response()->json(['message' => 'Hiba a szavak lekérésekor: '.$e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Szavak $szavak)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Szavak $szavak)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Szavak $szavak)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Szavak $szavak)
    {
        //
    }
}
