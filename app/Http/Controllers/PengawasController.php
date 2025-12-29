<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\LaporanKinerja;
use Illuminate\Http\Request;

class PengawasController extends Controller
{
    public function dashboard(Request $request)
    {
        $today = date('Y-m-d');
        
        // Filter laporan kinerja untuk tabel & badge produksi
        $query = LaporanKinerja::query();
        
        if ($request->filled('cari_nama')) {
            $query->where('nama_pegawai', 'like', '%' . $request->cari_nama . '%');
        }
        
        if ($request->filled('filter_bagian')) {
            $query->where('bagian', $request->filter_bagian);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }
        
        $laporan = $query->get();
        
        // Hitung jumlah per bagian berdasarkan filter (atau semua jika tanpa filter)
        $produksi1 = (clone $query)->where('bagian', 'Produksi 1')->count();
        $produksi2 = (clone $query)->where('bagian', 'Produksi 2')->count();

        // Laporan hari ini tetap khusus untuk tabel hari ini
        $laporanHariIni = LaporanKinerja::where('tanggal', $today)->get();
        
        return view('pengawas.dashboard', compact('laporan', 'laporanHariIni', 'produksi1', 'produksi2', 'today'));
    }

    public function laporan(Request $request)
    {
        // Filter laporan kinerja
        $query = LaporanKinerja::query();
        
        if ($request->filled('cari_nama')) {
            $query->where('nama_pegawai', 'like', '%' . $request->cari_nama . '%');
        }
        
        if ($request->filled('filter_bagian')) {
            $query->where('bagian', $request->filter_bagian);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }
        
        $laporan = $query->get();
        return view('pengawas.laporan', compact('laporan'));
    }

    public function tambahLaporan()
    {
        $pegawai = Pegawai::all();
        return view('pengawas.tambah_laporan', compact('pegawai'));
    }

    public function storeLaporan(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'bagian' => 'required',
            'tanggal' => 'required|date',
            'shift' => 'required',
            'jenis_kerja' => 'required',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'total_kerja' => 'required|numeric',
        ]);

        $pegawai = Pegawai::where('nama_pegawai', $request->nama_pegawai)->first();
        if (!$pegawai) {
            return back()->with('error', 'Pegawai tidak ditemukan.');
        }

        LaporanKinerja::create([
            'nama_pegawai' => $pegawai->nama_pegawai,
            'nip' => $pegawai->nip,
            'bagian' => $request->bagian,
            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'jenis_kerja' => $request->jenis_kerja,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'total_kerja' => $request->total_kerja,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('pengawas.laporan')->with('success', 'Laporan berhasil ditambahkan. Data akan muncul di dashboard.');
    }

    public function editLaporan($id)
    {
        // Validasi bahwa id ada dan numeric
        if (!$id || !is_numeric($id)) {
            return redirect()->route('pengawas.laporan')->with('error', 'ID laporan tidak valid.');
        }

        $laporan = LaporanKinerja::findOrFail($id);
        $pegawai = Pegawai::all();
        return view('pengawas.edit_laporan.index', compact('laporan','pegawai'));
    }

    public function updateLaporan(Request $request, $id)
    {
        // Validasi ID
        if (!$id || !is_numeric($id)) {
            return redirect()->route('pengawas.laporan')->with('error', 'ID laporan tidak valid.');
        }

        $laporan = LaporanKinerja::findOrFail($id);

        $request->validate([
            'nama_pegawai' => 'required',
            'bagian' => 'required',
            'tanggal' => 'required|date',
            'shift' => 'required',
            'jenis_kerja' => 'required',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'total_kerja' => 'required|numeric',
        ]);

        $pegawai = Pegawai::where('nama_pegawai', $request->nama_pegawai)->first();

        $laporan->update([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $pegawai->nip ?? '',
            'bagian' => $request->bagian,
            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'jenis_kerja' => $request->jenis_kerja,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'total_kerja' => $request->total_kerja,
            'catatan' => $request->catatan ?? '',
        ]);

        return redirect()->route('pengawas.laporan')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function hapusLaporan($id)
    {
        // Validasi bahwa id ada dan numeric
        if (!$id || !is_numeric($id)) {
            return redirect()->route('pengawas.laporan')->with('error', 'ID laporan tidak valid.');
        }

        $laporan = LaporanKinerja::findOrFail($id);
        $laporan->delete();

        // Reorder ID agar berurutan kembali (1, 2, 3, ...)
        $laporanAll = LaporanKinerja::orderBy('id_laporan')->get();
        $no = 1;
        foreach ($laporanAll as $item) {
            $item->id_laporan = $no;
            $item->save();
            $no++;
        }

        // Opsional: Reset auto increment agar data baru mulai dari angka terakhir + 1
        // \DB::statement("ALTER TABLE laporan_kinerja AUTO_INCREMENT = $no");

        return redirect()->route('pengawas.laporan')->with('success', 'Laporan berhasil dihapus dan urutan ID diperbarui.');
    }

    public function getNip($nama_pegawai)
    {
        $pegawai = Pegawai::where('nama_pegawai', $nama_pegawai)->first();
        return response()->json(['nip' => $pegawai->nip ?? '']);
    }
}
