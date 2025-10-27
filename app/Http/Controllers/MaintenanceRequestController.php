<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Kategori;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function create()
    {
        $kategoriList = Kategori::all();
        return view('maintenance.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|exists:kategori,id',
            'description' => 'required|string',
        ]);

        MaintenanceRequest::create([
            'user_id' => auth()->user()->id,
            'kategori_id' => $request->kategori,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->route('maintenance.index')->with('success', 'Pengajuan maintenance berhasil diajukan.');
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->user_id != auth()->id() && auth()->user()->role != 'SUPER ADMIN') {
            return redirect()->route('maintenance.index')->with('error', 'Anda tidak memiliki hak untuk mengedit pengajuan ini.');
        }

        $kategoriList = Kategori::all();
        return view('maintenance.edit', compact('maintenanceRequest', 'kategoriList'));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->user_id != auth()->id() && auth()->user()->role != 'SUPER ADMIN') {
            return redirect()->route('maintenance.index')->with('error', 'Anda tidak memiliki hak untuk mengedit pengajuan ini.');
        }

        $request->validate([
            'kategori' => 'required|exists:kategori,id',
            'description' => 'required|string',
        ]);

        // Hanya Super Admin yang bisa mengedit kategori dan deskripsi, tetapi user_id tetap
        $maintenanceRequest->update([
            'kategori_id' => $request->kategori,
            'description' => $request->description,
        ]);

        return redirect()->route('maintenance.index')->with('success', 'Pengajuan maintenance berhasil diperbarui.');
    }

    public function index()
    {
        // Mengambil data maintenance dengan relasi kategori dan mengurutkan berdasarkan created_at (terbaru pertama)
        $maintenanceRequests = MaintenanceRequest::with('kategori')
            ->orderBy('created_at', 'desc') // Mengurutkan berdasarkan created_at dari terbaru ke terlama
            ->get();

        return view('maintenance.index', compact('maintenanceRequests'));
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->user_id != auth()->id() && auth()->user()->role != 'SUPER ADMIN') {
            return redirect()->route('maintenance.index')->with('error', 'Anda tidak memiliki hak untuk menghapus pengajuan ini.');
        }

        $maintenanceRequest->delete();

        return redirect()->route('maintenance.index')->with('success', 'Pengajuan maintenance berhasil dihapus.');
    }

    public function updateStatus(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role != 'SUPER ADMIN') {
            return redirect()->route('maintenance.index')->with('error', 'Anda tidak memiliki hak untuk mengubah status pengajuan ini.');
        }

        $request->validate([
            'status' => 'required|in:pending,progress,done',
        ]);

        $maintenanceRequest->status = $request->status;
        $maintenanceRequest->save();

        return redirect()->route('maintenance.index')->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
