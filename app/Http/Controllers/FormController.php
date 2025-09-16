<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $form = Form::paginate(10);
        return view('form.index', compact('form'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('form.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam'   => 'required|string|max:255',
            'nama_barang'     => 'required|string|max:255',
            'jumlah_barang'   => 'required|integer',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        Form::create([
            'nama_peminjam'   => $request->nama_peminjam,
            'nama_barang'     => $request->nama_barang,
            'jumlah_barang'   => $request->jumlah_barang,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        'status'          => 'pending', 
        ]);

        return redirect('/')->with('success', 'Form peminjaman berhasil disubmit!');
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
    }

    /**
     * Approve form peminjaman.
     */
    public function approve($id)
    {
        $form = Form::findOrFail($id);
        $form->status = 'approved';
        $form->save();

        return redirect()->back()->with('success', 'Form berhasil di-approve');
    }

    public function decline($id)
    {
        $form = Form::findOrFail($id);
        $form->delete();

        return redirect()->back()->with('success', 'Form berhasil di-decline');
    }

}
