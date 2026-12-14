<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KategoriExport;
use App\Imports\KategoriImport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KategoriProduk::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('kategori_id', 'like', "%{$request->search}%")
                ->orWhere('nama_kategori', 'like', "%{$request->search}%")
                ->orWhere('deskripsi', 'like', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['kategori_id', 'nama_kategori', 'deskripsi', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc'); // default
        }

        $kategoriList = $query->paginate(5)->withQueryString();

        return view('admin.kategori.index', compact('kategoriList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id'         => 'required',
            'nama_kategori'         => 'required',
            'deskripsi'         => 'required',
        ]);

        try {
            KategoriProduk::create([
                'kategori_id'         => $validated['kategori_id'],
                'nama_kategori'         => $validated['nama_kategori'],
                'deskripsi'         => $validated['deskripsi'],
                'slug'         => Str::slug($request->nama_kategori),
            ]);

            return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan kategori produk.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kategori = KategoriProduk::findOrFail($id);
        return view('admin.kategori.show',compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategoriItem = KategoriProduk::findOrFail($id);

        return view('admin.kategori.edit', compact('kategoriItem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kategori_id'         => 'required',
            'nama_kategori'         => 'required',
            'deskripsi'         => 'required',
        ]);

        $kategori = KategoriProduk::findOrFail($id);

        try {
            $kategori->update([
                'kategori_id'         => $validated['kategori_id'],
                'nama_kategori'         => $validated['nama_kategori'],
                'deskripsi'         => $validated['deskripsi'],
                'slug'         => Str::slug($request->nama_kategori),
            ]);

            return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori Produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui kategori produk.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = KategoriProduk::findOrFail($id);

        $kategori->delete();

        try {
            $kategori->delete();

            return redirect()
                ->route('kategori.index')
                ->with('success', 'Kategori Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Terjadi kesalahan saat menghapus kategori produk.');
        }
    }

    public function exportExcel()
    {
        return Excel::download(new KategoriExport, 'kategori.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|max:2048',
        ]);

        try {
            Excel::import(new KategoriImport, $request->file('file'));

            return redirect()
                ->route('kategori.index')
                ->with('success', 'Data kategori produk berhasil diimport.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Gagal mengimport data kategori produk.');
        }
    }

    public function exportPdf(Request $request)
    {
        $query = KategoriProduk::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('kategori_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_kategori', 'ilike', "%{$request->search}%")
                ->orWhere('deskripsi', 'ilike', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['kategori_id', 'nama_kategori', 'deskripsi', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $kategori = $query->get();

        $pdf = Pdf::loadView('admin.kategori.laporanPDF', compact('kategori'))
                    ->setPaper('A4', 'portrait'); // vertikal

        return $pdf->stream('laporan-kategoriProduk.pdf');
    }
}
