<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\JenisIkan;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $jenisIkanId = $request->query('jenis_ikan_id');
        $status = $request->query('status');

        $query = Supplier::with('jenisIkans')->orderBy('kode_supplier');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari): void {
                $q->where('kode_supplier', 'like', "%{$cari}%")
                    ->orWhere('nama_supplier', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%")
                    ->orWhere('no_telepon', 'like', "%{$cari}%");
            });
        }

        if (! empty($jenisIkanId)) {
            $query->whereHas('jenisIkans', function ($q) use ($jenisIkanId): void {
                $q->where('jenis_ikans.id', $jenisIkanId);
            });
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $suppliers = $query->paginate(10)->withQueryString();
        $jenisIkans = JenisIkan::orderBy('kode_ikan')->get();
        $terakhirDiperbarui = Supplier::max('updated_at');

        return view('suppliers.index', compact(
            'suppliers',
            'jenisIkans',
            'cari',
            'jenisIkanId',
            'status',
            'terakhirDiperbarui'
        ));
    }

    public function create(): View
    {
        $jenisIkans = JenisIkan::orderBy('kode_ikan')->get();

        return view('suppliers.create', compact('jenisIkans'));
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $supplier = Supplier::create([
            'kode_supplier' => strtoupper($data['kode_supplier']),
            'nama_supplier' => $data['nama_supplier'],
            'alamat' => $data['alamat'],
            'no_telepon' => $data['no_telepon'],
            'status' => $data['status'],
        ]);

        $supplier->jenisIkans()->sync($data['jenis_ikan_ids']);

        return redirect()->route('suppliers.index')
            ->with('success', 'Data supplier ' . $supplier->nama_supplier . ' berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        $supplier->load('jenisIkans');
        $jenisIkans = JenisIkan::orderBy('kode_ikan')->get();

        return view('suppliers.edit', compact('supplier', 'jenisIkans'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $data = $request->validated();

        $supplier->update([
            'kode_supplier' => strtoupper($data['kode_supplier']),
            'nama_supplier' => $data['nama_supplier'],
            'alamat' => $data['alamat'],
            'no_telepon' => $data['no_telepon'],
            'status' => $data['status'],
        ]);

        $supplier->jenisIkans()->sync($data['jenis_ikan_ids']);

        return redirect()->route('suppliers.index')
            ->with('success', 'Data supplier ' . $supplier->nama_supplier . ' berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $nama = $supplier->nama_supplier;
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Data supplier ' . $nama . ' berhasil dihapus.');
    }

    public function suggest(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $items = Supplier::query()
            ->where(function ($query) use ($q): void {
                $query->where('kode_supplier', 'like', "%{$q}%")
                    ->orWhere('nama_supplier', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%");
            })
            ->orderBy('kode_supplier')
            ->limit(8)
            ->get(['id', 'kode_supplier', 'nama_supplier', 'alamat']);

        return response()->json($items);
    }
}
