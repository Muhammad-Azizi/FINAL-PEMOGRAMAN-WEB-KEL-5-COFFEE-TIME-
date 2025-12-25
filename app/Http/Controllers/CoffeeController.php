<?php

namespace App\Http\Controllers;

use App\Models\Coffee;
use Illuminate\Http\Request;

class CoffeeController extends Controller
{
    /**
     * Menampilkan daftar coffee shop
     * Dengan fitur search (nama / alamat)
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $coffees = Coffee::when($search, function ($query) use ($search) {
            $query->where('nama', 'like', "%$search%")
                  ->orWhere('alamat', 'like', "%$search%");
        })->get();

        return view('coffee.index', compact('coffees', 'search'));
    }

    /**
     * Halaman tambah coffee
     */
    public function create()
    {
        return view('coffee.create');
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        Coffee::create($request->all());
        return redirect()->route('coffee.index');
    }

    /**
     * Halaman edit coffee
     */
    public function edit($id)
    {
        $coffee = Coffee::findOrFail($id);
        return view('coffee.edit', compact('coffee'));
    }

    /**
     * Update data coffee
     */
    public function update(Request $request, $id)
    {
        Coffee::findOrFail($id)->update($request->all());
        return redirect()->route('coffee.index');
    }

    /**
     * Hapus data coffee
     */
    public function destroy($id)
    {
        Coffee::destroy($id);
        return redirect()->route('coffee.index');
    }

    /**
     * 👉 HALAMAN SELANJUTNYA (NEXT PAGE)
     */
    public function next($id)
    {
        $coffee = Coffee::findOrFail($id);
        return view('coffee.next', compact('coffee'));
    }
}
