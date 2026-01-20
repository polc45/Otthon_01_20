<?php

namespace App\Http\Controllers;

use App\Models\Torpe;
use App\Http\Requests\StoreTorpeRequest;
use App\Http\Requests\UpdateTorpeRequest;


class TorpeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $torpek = Torpe::all();
        return view("torpek.index", compact('torpek'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("torpek.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTorpeRequest $request)
    {
        $validated = $request->validated();

        Torpe::create($validated);

        return redirect()->route("torpek.index")->with("success", "Törpe sikeresen létrehozva.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Torpe $torpe)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Torpe $torpe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTorpeRequest $request, Torpe $torpe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Torpe $torpe)
    {
        //
    }
}
