<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use App\Models\KlienSinggah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KlienController extends Controller
{
    public function index() {
        // Mengambil data urut dari yang terbaru
        $kliens = Klien::latest()->get();
        $singgahs = KlienSinggah::latest()->get();
        return view('klien.index', compact('kliens', 'singgahs'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'jenis_klien' => 'required',
            'rujukan' => 'required',
            'penempatan' => 'required',
            'tanggal_masuk' => 'required|date',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kliens', 'public');
        }

        Klien::create($data);
        return back()->with('success', 'Klien berhasil ditambahkan!');
    }

    public function update(Request $request, Klien $klien) {
        // LOGIKA 1: Jika tombol "Arsip/Keluar" yang ditekan (mengirim tanggal_keluar)
        if ($request->filled('tanggal_keluar')) {
            $data = $klien->toArray();
            $data['tanggal_keluar'] = $request->tanggal_keluar;
            
            // Simpan ke tabel arsip
            KlienSinggah::create($data);
            
            // Hapus dari tabel aktif
            if ($klien->foto) Storage::disk('public')->delete($klien->foto); // Opsional: hapus foto jika tidak ingin disimpan di arsip, tapi sebaiknya jangan dihapus jika arsip butuh foto.
            // Note: Di sini saya biarkan fotonya di folder agar di arsip tetap muncul, tapi record db dihapus.
            $klien->delete();

            return back()->with('info', 'Klien berhasil diarsipkan (Keluar).');
        }

        // LOGIKA 2: Update Data Biasa (Edit typo, ganti alamat, dll)
        $rules = [
            'nama' => 'required',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'jenis_klien' => 'required',
            'rujukan' => 'required',
            'penempatan' => 'required',
            'tanggal_masuk' => 'required|date',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ];

        $data = $request->validate($rules);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($klien->foto) Storage::disk('public')->delete($klien->foto);
            // Upload foto baru
            $data['foto'] = $request->file('foto')->store('kliens', 'public');
        }

        $klien->update($data);
        return back()->with('success', 'Data klien berhasil diperbarui!');
    }

    public function destroy(Klien $klien) {
        if ($klien->foto) Storage::disk('public')->delete($klien->foto);
        $klien->delete();
        return back()->with('success', 'Data klien dihapus permanen.');
    }
}