<?php

namespace App\Http\Controllers;

use App\Models\PembayaranSpp;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeuanganController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $pembayarans = PembayaranSpp::with('siswa.user')
                ->latest('tahun')
                ->latest('bulan')
                ->paginate(20);
        } elseif (auth()->user()->isSiswa()) {
            $pembayarans = PembayaranSpp::where('siswa_id', auth()->user()->siswa->id)
                ->latest('tahun')
                ->latest('bulan')
                ->paginate(20);
        } else {
            abort(403);
        }

        return view('keuangan.index', compact('pembayarans'));
    }

    public function create()
    {
        $siswas = Siswa::with('user')->get();
        return view('keuangan.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'nullable|date',
            'metode' => 'nullable|in:tunai,transfer,lainnya',
            'bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'status' => 'required|in:belum,lunas',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti_path'] = $request->file('bukti')->store('spp', 'public');
        }

        PembayaranSpp::create($validated);

        return redirect()->route('keuangan.index')
            ->with('success', 'Pembayaran SPP berhasil dicatat');
    }

    public function laporan(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        
        $laporan = PembayaranSpp::with('siswa.user')
            ->where('tahun', $tahun)
            ->selectRaw('bulan, status, COUNT(*) as jumlah, SUM(jumlah) as total')
            ->groupBy('bulan', 'status')
            ->get();

        return view('keuangan.laporan', compact('laporan', 'tahun'));
    }
}
