<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komoditas;
use App\Models\SatuanLokal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KomoditasController extends Controller
{
    public function index(Request $request)
    {
        $komoditas = Komoditas::with('satuan')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->input('q').'%'))
            ->orderBy('nama')
            ->paginate(24)
            ->withQueryString();

        $stat = [
            'komoditas' => Komoditas::count(),
            'satuan' => SatuanLokal::count(),
            'aktif' => Komoditas::where('aktif', true)->count(),
        ];

        return view('admin.komoditas.index', compact('komoditas', 'stat'));
    }

    public function create()
    {
        return view('admin.komoditas.form', ['komoditas' => new Komoditas(['aktif' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $komoditas = Komoditas::create([
                'nama' => $data['nama'],
                'aktif' => $request->boolean('aktif'),
                'foto' => $this->simpanFoto($request, $data['nama']),
            ]);
            $this->syncSatuan($komoditas, $data['satuan']);
        });

        return redirect()->route('admin.komoditas.index')->with('status', "Komoditas {$data['nama']} ditambahkan.");
    }

    public function edit(Komoditas $komoditas)
    {
        $komoditas->load('satuan');

        return view('admin.komoditas.form', compact('komoditas'));
    }

    public function update(Request $request, Komoditas $komoditas)
    {
        $data = $this->validated($request, $komoditas);

        DB::transaction(function () use ($request, $data, $komoditas) {
            $foto = $this->simpanFoto($request, $data['nama']);
            if ($foto || $request->boolean('hapus_foto')) {
                $this->hapusFoto($komoditas);
            }

            $komoditas->update([
                'nama' => $data['nama'],
                'aktif' => $request->boolean('aktif'),
                'foto' => $foto ?? ($request->boolean('hapus_foto') ? null : $komoditas->foto),
            ]);
            $this->syncSatuan($komoditas, $data['satuan']);
        });

        return redirect()->route('admin.komoditas.index')->with('status', "Komoditas {$data['nama']} diperbarui.");
    }

    public function destroy(Komoditas $komoditas)
    {
        $this->hapusFoto($komoditas);
        $komoditas->delete();

        return redirect()->route('admin.komoditas.index')->with('status', "Komoditas {$komoditas->nama} dihapus.");
    }

    private function validated(Request $request, ?Komoditas $komoditas = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150', Rule::unique('komoditas', 'nama')->ignore($komoditas?->id)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'satuan' => ['required', 'array', 'min:1'],
            'satuan.*.id' => ['nullable', 'integer'],
            'satuan.*.nama' => ['required', 'string', 'max:100', 'distinct:ignore_case'],
            'satuan.*.berat' => ['required', 'numeric', 'gt:0'],
            'satuan.*.satuan_standar' => ['required', Rule::in(['gram', 'ml'])],
        ], [
            'satuan.required' => 'Minimal harus ada satu satuan lokal.',
            'satuan.*.nama.distinct' => 'Nama satuan lokal tidak boleh sama.',
        ], [
            'satuan.*.nama' => 'nama satuan lokal',
            'satuan.*.berat' => 'berat satuan',
            'satuan.*.satuan_standar' => 'satuan standar',
        ]);
    }

    private function syncSatuan(Komoditas $komoditas, array $rows): void
    {
        $ids = collect($rows)->pluck('id')->filter()->map(fn ($id) => (int) $id);
        $komoditas->satuan()->whereNotIn('id', $ids)->delete();

        foreach ($rows as $row) {
            $attr = ['nama' => trim($row['nama']), 'berat' => $row['berat'], 'satuan_standar' => $row['satuan_standar']];
            $existing = ! empty($row['id']) ? $komoditas->satuan()->find($row['id']) : null;
            $existing ? $existing->update($attr) : $komoditas->satuan()->create($attr);
        }
    }

    private function simpanFoto(Request $request, string $nama): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        $file = $request->file('foto');
        $namaFile = Str::slug($nama).'-'.Str::lower(Str::random(6)).'.'.$file->extension();
        $file->move(public_path('images/komoditas'), $namaFile);

        return $namaFile;
    }

    private function hapusFoto(Komoditas $komoditas): void
    {
        if ($komoditas->foto && is_file($path = public_path('images/komoditas/'.$komoditas->foto))) {
            @unlink($path);
        }
    }
}
