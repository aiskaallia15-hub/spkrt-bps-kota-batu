<?php

namespace Database\Seeders;

use App\Models\Komoditas;
use Illuminate\Database\Seeder;

class KomoditasSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require __DIR__.'/data/komoditas.php' as $row) {
            $komoditas = Komoditas::updateOrCreate(['nama' => $row['nama']], ['foto' => $row['foto']]);

            foreach ($row['satuan'] as $s) {
                $komoditas->satuan()->updateOrCreate(
                    ['nama' => $s['nama']],
                    ['berat' => $s['berat'], 'satuan_standar' => $s['satuan_standar']],
                );
            }
        }
    }
}
