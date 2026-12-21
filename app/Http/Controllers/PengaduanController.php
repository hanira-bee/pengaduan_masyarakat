<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengaduan;
use App\Models\Admin;

class PengaduanController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna'     => 'required|string|max:255',
            'judul_pengaduan'   => 'required|string|max:255',
            'tgl_lapor'         => 'required|date',
            'status_laporan'    => 'nullable|in:diterima,proses,selesai,ditolak',
            'lokasi'            => 'required|string|max:255',
            'kategori'          => 'required|in:fasilitas_rusak,jalan_rusak,kebersihan,lainnya',
            'deskripsi'         => 'required|string',
            'lampiran'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lampiranName = null;
        
        if ($request->hasFile('lampiran')) {
            $lampiran = $request->file('lampiran');
            $lampiranName = Str::random(10) . '.' . $lampiran->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('lampiran', $lampiran, $lampiranName);
        }

        Pengaduan::create([
            'admin_id' => null,
            'nama_pengguna' => $request->nama_pengguna,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'status_laporan' => $request->status_laporan ?? 'diterima',
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $lampiranName,
        ]);

        return redirect('/')->with('success', 'Pengaduan anda berhasil disimpan.');
    }

     public function pengaduan()
    {
        $pengaduan = Pengaduan::with('admin')->get();
        return view('pengaduan', compact('pengaduan'));
    }

     public function edit(String $id)
    {
        $admins = Admin::all();
        $pengaduans = Pengaduan::find($id);
        return view('pengaduan.edit', compact('admins', 'pengaduans'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'admin_id'          => 'nullable',
            'nama_pengguna'     => 'required|string|max:255',
            'judul_pengaduan'   => 'required|string|max:255',
            'tgl_lapor'         => 'required|date',
            'status_laporan'    => 'required|in:diterima,proses,selesai,ditolak',
            'lokasi'            => 'required|string|max:255',
            'kategori'          => 'required|in:fasilitas_rusak,jalan_rusak,kebersihan,lainnya',
            'deskripsi'         => 'required|string',
            'lampiran'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lampiranName = $pengaduan->lampiran;
        
        if ($request->hasFile('lampiran')) {
            if ($pengaduan->lampiran) {
                Storage::disk('public')->delete($pengaduan->lampiran);
            }

            $lampiran = $request->file('lampiran');
            $lampiranName = Str::random(10) . '.' . $lampiran->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('lampiran', $lampiran, $lampiranName);
        }

        $pengaduan->update([
            'admin_id' => $request->admin_id,
            'nama_pengguna' => $request->nama_pengguna,
            'judul_pengaduan' => $request->judul_pengaduan,
            'tgl_lapor' => $request->tgl_lapor,
            'status_laporan' => $request->status_laporan,
            'lokasi' => $request->lokasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lampiran' => $lampiranName,
        ]);

        return redirect('pengaduan')->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(String $id)
    {
        $pengaduan = Pengaduan::find($id);

        if ($pengaduan->lampiran != null) {
            Storage::disk('public')->delete('lampiran/' . $pengaduan->lampiran);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan')->with('success', 'Data Pengaduan berhasil dihapus');
    }
}
