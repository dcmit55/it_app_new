<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;


class AssetController extends Controller
{
    public function exportPdf(Request $request)
    {
        $query = Asset::with(['pemilikUser', 'kategori']);

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('pemilik')) {
            $query->where('pemilik_id', $request->pemilik);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $assets = $query->get();
        $kondisis = \App\Models\Asset::$kondisis;

        $fileNameParts = ['assets'];

        if ($request->filled('kategori')) {
            $kategoriName = Kategori::find($request->kategori)?->nama_kategori ?? 'kategori';
            $fileNameParts[] = str_replace(' ', '_', strtolower($kategoriName));
        }

        if ($request->filled('pemilik')) {
            $userName = User::find($request->pemilik)?->name ?? 'pemilik';
            $fileNameParts[] = str_replace(' ', '_', strtolower($userName));
        }

        if ($request->filled('kondisi')) {
            $fileNameParts[] = strtolower($request->kondisi);
        }

        $fileName = implode('_', $fileNameParts) . '.pdf';

        // Generate PDF
        $pdf = PDF::loadView('assets.pdf', compact('assets', 'kondisis'));

        return $pdf->download($fileName);
    }



    public function index(Request $request)
    {
        $query = Asset::with(['pemilikUser', 'kategori']);

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('pemilik')) {
            $query->where('pemilik_id', $request->pemilik);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        // dd($request->all());
        // dd($request->);


        $assets = $query->paginate(10);
        $kategoriList = Kategori::all();
        $pemilikList = User::all();
        $kondisis = Asset::$kondisis;

        return view('assets.index', compact('assets', 'kategoriList', 'pemilikList', 'kondisis'));
    }


    public function create()
    {
        $users = User::all();
        $kategoriList = Kategori::all();
        return view('assets.create', compact('users', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'pemilik_id' => 'required|exists:users,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('nama', 'kategori_id', 'lokasi', 'kondisi', 'pemilik_id');


        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('assets', 'public');
            $data['foto'] = $path;
        }


        Asset::create($data);


        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }
    public function edit($id)
    {

        $asset = Asset::findOrFail($id);


        $kategoriList = Kategori::all();
        $users = User::all();


        return view('assets.edit', compact('asset', 'users', 'kategoriList'));
    }



    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'lokasi' => 'required',
            'kondisi' => ['required', Rule::in(\App\Models\Asset::$kondisis)],
            'user_id' => 'nullable|exists:users,id',
            'pemilik_id' => 'required|exists:users,id',
            'foto' => 'nullable|image|max:2048',
        ]);
        $data = $request->only('nama', 'kategori_id', 'lokasi', 'kondisi', 'user_id', 'pemilik_id');

        if ($request->hasFile('foto')) {
            if ($asset->foto) {
                Storage::disk('public')->delete($asset->foto);
            }
            $path = $request->file('foto')->store('assets', 'public');
            $data['foto'] = $path;
        }

        $asset->update($data);

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        if ($asset->foto) {
            Storage::disk('public')->delete($asset->foto);
        }

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}
