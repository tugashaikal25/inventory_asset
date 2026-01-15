<?php

namespace Modules\Warna\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WarnaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $warna = $string->input('cari');

        $kall = Warna::query();

        if ($warna){
            $kall->wher(function($query) use ($warna) {
                $query->where('kode_warna','like','%' . $warna . '%')
                    ->orwhere('nama_warna','like','%' . $warna . '%');
            });
}
        $kall = $kalll->latest()->paginate(10);

        return view('inventoryasset::index', compact('kall','warna'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventoryasset::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('inventoryasset::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('inventoryasset::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
