<?php

namespace App\Http\Controllers;

use App\Models\DataBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DataBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listBarang()
    {
        $data = DataBarang::all();
        // dd($data);
        return view('landing.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function tambahBarang()
    {
        // kalo create cuma return form
        return view('landing.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function simpanBarang(Request $request)
    {
        // $messages = [
        //     'id_barang.unique' => 'Barang sudah ada dengan ID yang sama.',
        // ];

        $validator = Validator::make($request->all(), [
            'id_barang' => 'string|required|unique:data_barangs,id_barang',
            'nama_barang' => 'required',
            'harga' => 'numeric|required',
            'stok' => 'required|numeric',
            'gambar' => 'required'
        ]/*, $messages*/);

        if ($validator->fails()) {
            // Check if the error is specifically due to a duplicate `id_barang`
            if ($validator->errors()->has('id_barang')) {
                // Customize error message for duplicate `id_barang`
                return redirect()->back()
                ->with('error', 'Barang dengan ' . $id_barang . ' tersebut sudah ada!')
                    ->withInput();
            }

            // Return other validation errors as usual
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $validated = $validator->validated();
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/');
            $image->move($destinationPath, $name);
            $validated['gambar'] = $name; // Add the image name to validated data
        }
        // declare model kita
        if (DataBarang::create($validated)) {
            return redirect()->route('list-barang')->with('success', 'Barang berhasil dibuat!');
        } else {
            return redirect()->back()->with('failed', 'Barang gagal dibuat :(');
        }
    }

    /**
     * Display the specified resource.
     */
    public function detailBarang(DataBarang $dataBarang, $id_barang)
    {
        $data = DataBarang::find($id_barang);
        if (!$data) {
            return redirect()->route('list-barang')->with('error', 'Barang tidak ada!');
        }
        return view('landing.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editBarang(DataBarang $dataBarang, $id_barang)
    {
        $data = DataBarang::find($id_barang);
        if (!$data) {
            return redirect()->route('list-barang')->with('error', 'Barang tidak ada!');
        }
        return view('landing.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateBarang(Request $request, DataBarang $dataBarang, $id_barang)
    {

        $validator = Validator::make($request->all(), [
            'id_barang' => 'required|string|unique:data_barangs,id_barang',
            'nama_barang' => 'required',
            'harga' => 'numeric|required',
            'stok' => 'required|numeric',
            'gambar' => 'required'
        ]);

        if ($validator->fails()) {
            // Check if the error is specifically due to a duplicate `id_barang`
            if ($validator->errors()->has('id_barang')) {
                // Customize error message for duplicate `id_barang`
                return redirect()->back()
                    ->with('error', 'Barang dengan ' . $id_barang . ' tersebut sudah ada!')
                    ->withInput();
            }

            // Return other validation errors as usual
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/');
            $image->move($destinationPath, $name);
            $validated['gambar'] = $name; // Add the image name to validated data
        }

        $data = DataBarang::findOrFail($id_barang);
        if (!$data) {
            return redirect()->route('list-barang')->with('error', 'Barang tidak ada!');
        }
        // declare model kita
        if ($data) {
            $data->update($validated);
            return redirect()->route('list-barang')->with('success', 'Barang berhasil di-update!');
        } else {
            return redirect()->back()->with('failed', 'Barang gagal di-update :(');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function hapusBarang($id_barang)
    {
        // karena kolom id namanya bukan id tapi id_barang--harus dideclare dulu di model
        $data = DataBarang::findOrFail($id_barang);
        if (!$data) {
            return redirect()->route('list-barang')->with('error', 'Barang tidak ada!');
        }
        if ($data) {
            $data->delete();
            return redirect()->route('list-barang')->with('success', 'Barang berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Barang gagal dihapus :(');
        }
    }
}
