<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CabangExport;
use App\Imports\CabangImport;
use Barryvdh\DomPDF\Facade\Pdf;

class CabangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Cabang::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('cabang_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_cabang', 'ilike', "%{$request->search}%")
                ->orWhere('alamat', 'ilike', "%{$request->search}%")
                ->orWhere('telepon', 'ilike', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['cabang_id', 'nama_cabang', 'alamat', 'telepon', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc'); // default
        }

        $cabang = $query->paginate(5)->withQueryString();

        return view('admin.cabang.index', compact('cabang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cabang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabang_id'         => 'required',
            'nama_cabang'         => 'required',
            'alamat'         => 'required',
            'telepon'         => 'required',
        ]);

        try {
            Cabang::create([
                'cabang_id'         => $validated['cabang_id'],
                'nama_cabang'         => $validated['nama_cabang'],
                'alamat'         => $validated['alamat'],
                'telepon'         => $validated['telepon'],
            ]);

            return redirect()
                ->route('cabang.index')
                ->with('success', 'Cabang berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan cabang.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cabang = Cabang::findOrFail($id);
        return view('admin.cabang.show',compact('cabang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cabang = Cabang::findOrFail($id);
        return view('admin.cabang.edit',compact('cabang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'cabang_id'         => 'required',
            'nama_cabang'         => 'required',
            'alamat'         => 'required',
            'telepon'         => 'required',
        ]);

        $cabang = Cabang::findOrFail($id);

        try {
            $cabang->update([
                'cabang_id'         => $validated['cabang_id'],
                'nama_cabang'         => $validated['nama_cabang'],
                'alamat'         => $validated['alamat'],
                'telepon'         => $validated['telepon'],
            ]);

            return redirect()
                ->route('cabang.index')
                ->with('success', 'Cabang berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui cabang.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cabang = Cabang::findOrFail($id);

        $cabang->delete();

        try {
            $cabang->delete();

            return redirect()
                ->route('cabang.index')
                ->with('success', 'Cabang berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('cabang.index')
                ->with('error', 'Terjadi kesalahan saat menghapus cabang.');
        }
    }

    public function exportExcel()
    {
        return Excel::download(new CabangExport, 'cabang.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|max:2048',
        ]);

        try {
            Excel::import(new CabangImport, $request->file('file'));

            return redirect()
                ->route('cabang.index')
                ->with('success', 'Data cabang berhasil diimport.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('cabang.index')
                ->with('error', 'Gagal mengimport data cabang.');
        }
    }

    public function exportPdf(Request $request)
    {
        $query = Cabang::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('cabang_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_cabang', 'ilike', "%{$request->search}%")
                ->orWhere('alamat', 'ilike', "%{$request->search}%")
                ->orWhere('telepon', 'ilike', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['cabang_id', 'nama_cabang', 'alamat', 'telepon', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $cabang = $query->get();

        $pdf = Pdf::loadView('admin.cabang.laporanPDF', compact('cabang'))
                    ->setPaper('A4', 'portrait'); // vertikal

        return $pdf->stream('laporan-cabang.pdf');
    }
}
