<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class AdminKategoriController extends Controller
{
    public function index()
{
    $data = [
        'title'    => 'Manajemen Kategori',
        'kategori' => Kategori::all(),
        'content'  => 'admin.kategori.index'
    ];

    return view('admin.layouts.wrapper', $data);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         $data = [
            'title' => 'Tambah Kategori',
            'content' => 'admin/kategori/add'
        ];

        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());
        $data = $request->validate([
            'name'      => 'required',

        ]);

        Kategori::create($data);
        Alert::success('SUKSES', 'Data Berhasil dibuat', 'Type');
        return redirect('/admin/posts/kategori');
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
        //
         $data = [
            'title' => 'Edit Kategori',
            'kategori'   => Kategori::find($id),
            'content' => 'admin/kategori/add'
        ];

        return view('admin.layouts.wrapper', $data);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $kategori = Kategori::find($id);
        $data = $request->validate([
           'name'      => 'required',

        ]);

        $kategori->update($data);
        Alert::success('SUKSES', 'Data Berhasil diupdate', 'Type') ;
        return redirect('/admin/posts/kategori');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        Alert::success('SUKSES', 'Data Berhasil dihapus', 'Type');
        return redirect('/admin/posts/kategori');
    }
}
