<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProdukExport;
use App\Imports\ProdukImport;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('produk_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_produk', 'ilike', "%{$request->search}%")
                ->orWhere('kategori_id', 'ilike', "%{$request->search}%")
                ->orWhere('cabang_id', 'ilike', "%{$request->search}%")
                ->orWhere('deskripsi', 'ilike', "%{$request->search}%")
                ->orWhere('harga', 'ilike', "%{$request->search}%")
                ->orWhere('stok', 'ilike', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['produk_id', 'nama_produk', 'kategori_id', 'cabang_id', 'deskripsi', 'harga', 'stok', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc'); // default
        }

        $produk = $query->paginate(10)->withQueryString();

        return view('admin.produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = KategoriProduk::all();
        $cabang = Cabang::all();

        return view('admin.produk.create', compact('kategori', 'cabang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id'         => 'required',
            'nama_produk'         => 'required',
            'kategori_id'         => 'required',
            'cabang_id'         => 'required',
            'deskripsi'         => 'required',
            'harga'         => 'required|numeric',
            'stok'         => 'required|numeric',
            'gambar'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $image = $request->file('gambar');

        $slug = Str::slug($request->nama_produk);
        $extension = $image->getClientOriginalExtension();
        $filename = $slug . '-' . uniqid() . '.' . $extension;

        Storage::disk('public')->putFileAs(
            'produk',
            $image,
            $filename
        );

        Produk::create([
            'produk_id'         => $request->produk_id,
            'nama_produk'         => $request->nama_produk,
            'kategori_id'         => $request->kategori_id,
            'cabang_id'         => $request->cabang_id,
            'deskripsi'   => $request->deskripsi,
            'harga'         => $request->harga,
            'stok'         => $request->stok,
            'gambar'         => $filename,
            'slug'         => $slug,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        try {
            Produk::create($validated);

            return redirect()
                ->route('produk.index')
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan produk.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.index',compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = KategoriProduk::all();
        $cabang = Cabang::all();
        return view('admin.produk.edit',compact('produk', 'kategori', 'cabang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'produk_id'         => 'required',
            'nama_produk'         => 'required',
            'kategori_id'         => 'required',
            'cabang_id'         => 'required',
            'deskripsi'         => 'required',
            'harga'         => 'required|numeric',
            'stok'         => 'required|numeric',
            'gambar'         => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $slug = Str::slug($request->nama_produk);
        $filename = $produk->gambar;

        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');

            if ($produk->gambar && Storage::disk('public')->exists('produk/' . $produk->gambar)) {
                Storage::disk('public')->delete('produk/' . $produk->gambar);
            }

            $extension = $image->getClientOriginalExtension();
            $filename = $slug . '-' . uniqid() . '.' . $extension;

            Storage::disk('public')->putFileAs('produk', $image, $filename);
        }

        try {
            $produk->update([
                'produk_id'     => $request->produk_id,
                'nama_produk'   => $request->nama_produk,
                'kategori_id'   => $request->kategori_id,
                'cabang_id'     => $request->cabang_id,
                'deskripsi'     => $request->deskripsi,
                'harga'         => $request->harga,
                'stok'          => $request->stok,
                'slug'          => $slug,
                'gambar'        => $filename,
                'updated_at' => now(),
            ]);

            return redirect()
                ->route('produk.index')
                ->with('success', 'Produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        Storage::disk('public')->delete('produk/' . $produk->gambar);

        $produk->delete();

        try {
            $produk->delete();

            return redirect()
                ->route('produk.index')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }

    public function exportExcel()
    {
        return Excel::download(new ProdukExport, 'produk.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
        ]);

        try {
            Excel::import(new ProdukImport, $request->file('file'));

            return redirect()
                ->route('produk.index')
                ->with('success', 'Data produk berhasil diimport.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'Gagal mengimport data produk.');
        }
    }

    public function exportPdf(Request $request)
    {
        $query = Produk::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('produk_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_produk', 'ilike', "%{$request->search}%")
                ->orWhere('kategori_id', 'ilike', "%{$request->search}%")
                ->orWhere('cabang_id', 'ilike', "%{$request->search}%")
                ->orWhere('deskripsi', 'ilike', "%{$request->search}%")
                ->orWhere('harga', 'ilike', "%{$request->search}%")
                ->orWhere('stok', 'ilike', "%{$request->search}%");
            });
        }

        $allowedSortBy = ['produk_id', 'nama_produk', 'kategori_id', 'cabang_id', 'deskripsi', 'harga', 'stok', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        $sortBy = $request->sort_by;
        $sortDir = $request->sort_dir;

        if (in_array($sortBy, $allowedSortBy) && in_array($sortDir, $allowedSortDir)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $produk = $query->get();

        $pdf = Pdf::loadView('admin.produk.laporanPDF', compact('produk'))
                    ->setPaper('A4', 'portrait'); // vertikal

        return $pdf->stream('laporan-produk.pdf');
    }
}
