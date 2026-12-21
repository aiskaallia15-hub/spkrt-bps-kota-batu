<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use App\Models\SatuanLokal;
use App\Support\Angka;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KonversiController extends Controller
{
    /** Halaman konversi publik (tanpa login). */
    public function index()
    {
        $komoditas = Komoditas::with('satuan')
            ->where('aktif', true)
            ->orderBy('nama')
            ->get()
            ->filter(fn ($k) => $k->satuan->isNotEmpty())
            ->map(fn ($k) => [
                'id' => $k->id,
                'nama' => $k->nama,
                'foto' => $k->foto_url,
                'foto_full' => $k->foto_full_url,
                'satuan' => $k->satuan->map(fn ($s) => [
                    'id' => $s->id,
                    'nama' => $s->nama,
                    'berat' => $s->berat,
                    'satuan_standar' => $s->satuan_standar,
                ])->values(),
            ])
            ->values();

        return view('konversi.index', compact('komoditas'));
    }

    /** Hitung berat satuan standar = volume x berat satuan. Hasil hanya ditampilkan, tidak disimpan. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'komoditas_id' => ['required', 'integer', 'exists:komoditas,id'],
            'satuan_lokal_id' => ['required', 'integer'],
            'volume' => ['required', 'numeric', 'gt:0', 'max:1000000'],
        ], [], [
            'komoditas_id' => 'komoditas',
            'satuan_lokal_id' => 'satuan lokal',
        ]);

        $satuan = SatuanLokal::with('komoditas')
            ->where('komoditas_id', $data['komoditas_id'])
            ->find($data['satuan_lokal_id']);

        if (! $satuan || ! $satuan->komoditas->aktif) {
            throw ValidationException::withMessages(['satuan_lokal_id' => 'Satuan lokal tidak sesuai dengan komoditas.']);
        }

        $volume = (float) $data['volume'];
        $hasil = round($volume * $satuan->berat, 3);

        $hasilData = [
            'komoditas' => $satuan->komoditas->nama,
            'foto' => $satuan->komoditas->foto_url,
            'volume' => Angka::format($volume, 3),
            'satuan_lokal' => $satuan->nama,
            'berat_satuan' => Angka::format($satuan->berat, 3),
            'hasil' => Angka::format($hasil, 3),
            'satuan_standar' => $satuan->satuan_standar,
            'hasil_kg' => $hasil >= 1000 ? Angka::format($hasil / 1000, 3).' '.($satuan->satuan_standar === 'ml' ? 'liter' : 'kg') : null,
        ];

        if ($request->expectsJson()) {
            return response()->json($hasilData);
        }

        return back()->withInput()->with('hasil', $hasilData);
    }
}
