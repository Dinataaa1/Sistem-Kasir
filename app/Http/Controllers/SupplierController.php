<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('purchases')
            ->orderBy('nama_supplier')
            ->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:30|unique:suppliers,kode_supplier',
            'nama_supplier' => 'required|string|max:120',
            'no_hp'         => 'nullable|string|max:25',
            'email'         => 'nullable|email|max:120',
            'alamat'        => 'nullable|string|max:300',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'kode_supplier' => [
                'required',
                'string',
                'max:30',
                Rule::unique('suppliers', 'kode_supplier')->ignore($supplier->id),
            ],
            'nama_supplier' => 'required|string|max:120',
            'no_hp'         => 'nullable|string|max:25',
            'email'         => 'nullable|email|max:120',
            'alamat'        => 'nullable|string|max:300',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::withCount('purchases')->findOrFail($id);

        if ($supplier->purchases_count > 0) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier tidak dapat dihapus karena sudah memiliki riwayat pembelian.');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
