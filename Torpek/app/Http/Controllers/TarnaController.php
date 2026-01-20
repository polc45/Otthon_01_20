<?php

namespace App\Http\Controllers;

use App\Models\Tarna;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTarnaRequest;
use App\Http\Requests\UpdateTarnaRequest;

class TarnaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tarnak = Tarna::all();
        return view("tarnak.index", compact('tarnak'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tarnak.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'kozet_id' => ['nullable','integer'],
        ]);

        Tarna::create($data);

        return redirect()->route('tarnak.index')->with('success', 'Tarna created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarna $tarna)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarna $tarna)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTarnaRequest $request, Tarna $tarna)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarna $tarna)
    {
        //
    }
}
