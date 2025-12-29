<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\LaporanKinerja;
use App\Models\RekapLaporan;
use Illuminate\Http\Request;

class HRDController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalPegawai = Pegawai::count();
        $today = date('Y-m-d');
        $laporanHariIni = LaporanKinerja::where('tanggal', $today)->count();
        
        // Filter rekap laporan
        $query = RekapLaporan::query();
        
        if ($request->filled('cari_nama')) {
            $query->where('nama_pegawai', 'like', '%' . $request->cari_nama . '%');
        }
        
        if ($request->filled('filter_periode')) {
            $query->where('periode', $request->filter_periode);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_mulai', '<=', $request->tanggal)
                  ->whereDate('tanggal_selesai', '>=', $request->tanggal);
        }
        
        $rekapLaporan = $query->get();
        $totalRekapLaporan = $rekapLaporan->count();
        
        return view('hrd.dashboard', compact('totalPegawai', 'totalRekapLaporan', 'laporanHariIni', 'rekapLaporan'));
    }

    public function dataPegawai(Request $request)
    {
        // Filter pegawai
        $query = Pegawai::query();
        
        if ($request->filled('cari_nama')) {
            $query->where('nama_pegawai', 'like', '%' . $request->cari_nama . '%');
        }
        
        if ($request->filled('filter_bagian')) {
            $query->where('bagian', $request->filter_bagian);
        }
        
        $pegawai = $query->get();
        return view('hrd.data_pegawai', compact('pegawai'));
    }

    public function tambahPegawai()
    {
        return view('hrd.tambah_pegawai');
    }

    public function storePegawai(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'bagian' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
        ]);

        Pegawai::create([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip ?? '',
            'bagian' => $request->bagian ?? '',
            'alamat' => $request->alamat ?? '',
            'kontak' => $request->kontak ?? '',
        ]);

        return redirect()->route('hrd.data_pegawai')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function editPegawai($id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);
            return view('hrd.edit_pegawai', compact('pegawai'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.data_pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }
    }

    public function updatePegawai(Request $request, $id)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'bagian' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
        ]);

        try {
            $pegawai = Pegawai::findOrFail($id);
            $pegawai->update([
                'nama_pegawai' => $request->nama_pegawai,
                'nip' => $request->nip ?? '',
                'bagian' => $request->bagian ?? '',
                'alamat' => $request->alamat ?? '',
                'kontak' => $request->kontak ?? '',
            ]);

            return redirect()->route('hrd.data_pegawai')->with('success', 'Data pegawai berhasil diupdate.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.data_pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }
    }

    public function hapusPegawai($id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);
            $pegawai->delete();
            return redirect()->route('hrd.data_pegawai')->with('success', 'Data pegawai berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.data_pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }
    }

    public function riwayatLaporan(Request $request)
    {
        // Filter riwayat laporan kinerja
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

        return view('hrd.riwayat_laporan', compact('laporan'));
    }

    public function rekapLaporan(Request $request)
    {
        // Filter rekap laporan
        $query = RekapLaporan::query();
        
        if ($request->filled('cari_nama')) {
            $query->where('nama_pegawai', 'like', '%' . $request->cari_nama . '%');
        }
        
        if ($request->filled('filter_periode')) {
            $query->where('periode', $request->filter_periode);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_mulai', '<=', $request->tanggal)
                  ->whereDate('tanggal_selesai', '>=', $request->tanggal);
        }
        
        $rekap = $query->get();
        
        return view('hrd.rekap_laporan', compact('rekap'));
    }

    public function tambahRekapLaporan()
    {
        $pegawai = Pegawai::all();
        return view('hrd.tambah_rekap_laporan', compact('pegawai'));
    }

    public function storeRekapLaporan(Request $request)
    {
        $request->validate([
            'periode' => 'required|in:minggu,bulan,tahun',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'nama_pegawai' => 'required',
            'bagian' => 'required|in:Produksi 1,Produksi 2',
            'total_kerja' => 'required|numeric|min:0',
        ]);

        $pegawai = Pegawai::where('nama_pegawai', $request->nama_pegawai)->first();

        RekapLaporan::create([
            'periode' => $request->periode,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $pegawai->nip ?? '',
            'bagian' => $request->bagian,
            'total_kerja' => $request->total_kerja,
            'catatan' => $request->catatan ?? '',
        ]);

        return redirect()->route('hrd.rekap_laporan')->with('success', 'Rekap laporan berhasil ditambahkan.');
    }

    public function editRekapLaporan($id_rekap)
    {
        try {
            $rekap = RekapLaporan::findOrFail($id_rekap);
            $pegawai = Pegawai::all();
            return view('hrd.edit_rekap_laporan', compact('rekap', 'pegawai'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.rekap_laporan')->with('error', 'Rekap laporan tidak ditemukan.');
        }
    }

    public function updateRekapLaporan(Request $request, $id_rekap)
    {
        $request->validate([
            'periode' => 'required|in:minggu,bulan,tahun',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'nama_pegawai' => 'required',
            'bagian' => 'required|in:Produksi 1,Produksi 2',
            'total_kerja' => 'required|numeric|min:0',
        ]);

        try {
            $rekap = RekapLaporan::findOrFail($id_rekap);
            $pegawai = Pegawai::where('nama_pegawai', $request->nama_pegawai)->first();

            $rekap->update([
                'periode' => $request->periode,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'nama_pegawai' => $request->nama_pegawai,
                'nip' => $pegawai->nip ?? '',
                'bagian' => $request->bagian,
                'total_kerja' => $request->total_kerja,
                'catatan' => $request->catatan ?? '',
            ]);

            return redirect()->route('hrd.rekap_laporan')->with('success', 'Rekap laporan berhasil diupdate.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.rekap_laporan')->with('error', 'Rekap laporan tidak ditemukan.');
        }
    }

    public function hapusRekapLaporan($id_rekap)
    {
        try {
            $rekap = RekapLaporan::findOrFail($id_rekap);
            $rekap->delete();
            return redirect()->route('hrd.rekap_laporan')->with('success', 'Rekap laporan berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('hrd.rekap_laporan')->with('error', 'Rekap laporan tidak ditemukan.');
        }
    }
}
