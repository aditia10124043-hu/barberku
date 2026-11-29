<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarberRequest;
use App\Models\Barber;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $barbers = Barber::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('barbers.index', compact('barbers', 'search'));
    }

    public function create()
    {
        return view('barbers.create');
    }

    public function store(BarberRequest $request)
    {
        Barber::create($request->validated());

        return redirect()->route('barbers.index')
            ->with('success', 'Barber berhasil ditambahkan.');
    }

    public function edit(Barber $barber)
    {
        return view('barbers.edit', compact('barber'));
    }

    public function update(BarberRequest $request, Barber $barber)
    {
        $barber->update($request->validated());

        return redirect()->route('barbers.index')
            ->with('success', 'Data barber berhasil diperbarui.');
    }

    public function toggle(Barber $barber)
    {
        $barber->update(['is_active' => ! $barber->is_active]);

        return redirect()->route('barbers.index')
            ->with('success', $barber->is_active
                ? "{$barber->name} diaktifkan."
                : "{$barber->name} dinonaktifkan.");
    }

    public function destroy(Barber $barber)
    {
        try {
            $barber->delete();
        } catch (QueryException $e) {
            // Barber yang sudah ada di riwayat transaksi tidak boleh dihapus (restrictOnDelete).
            return redirect()->route('barbers.index')
                ->with('error', 'Barber tidak bisa dihapus karena sudah ada di riwayat transaksi. Nonaktifkan saja.');
        }

        return redirect()->route('barbers.index')
            ->with('success', 'Barber berhasil dihapus.');
    }
}
