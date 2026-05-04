<?php

namespace App\Http\Controllers;

use App\Models\Clothe;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class ClotheController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create clothes', only: ['create', 'store']),
            new Middleware('permission:edit clothes', only: ['edit', 'update']),
            new Middleware('permission:delete clothes', only: ['destroy']),
        ];
    }

    public function index()
    {
        $clothes = Clothe::latest()->get();
        return view('clothes.index', compact('clothes'));
    }

    public function create()
    {
        return view('clothes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pakaian' => 'required|string|max:255',
            'ukuran' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
        ]);

        Clothe::create($validated);

        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil ditambahkan!');
    }

    public function edit(Clothe $clothes)
    {
        return view('clothes.edit', compact('clothes'));
    }

    public function update(Request $request, Clothe $clothes)
    {
        if (Auth::user()->hasRole('staff')) {
            $validated = $request->validate([
                'stok' => 'required|integer',
            ]);
        } else {
            $validated = $request->validate([
                'nama_pakaian' => 'required|string|max:255',
                'ukuran'       => 'required',
                'stok'         => 'required|integer',
                'harga'        => 'required|numeric',
            ]);
        }

        $clothes->update($validated);

        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil diperbarui!');
    }

    public function destroy(Clothe $clothes)
    {
        $clothes->delete();
        return redirect()->route('clothes.index')->with('status', 'Pakaian berhasil dihapus!');
    }
}
