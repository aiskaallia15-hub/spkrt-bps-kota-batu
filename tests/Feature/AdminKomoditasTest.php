<?php

namespace Tests\Feature;

use App\Models\Komoditas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminKomoditasTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Komoditas Uji',
            'aktif' => '1',
            'satuan' => [['id' => '', 'nama' => 'ikat', 'berat' => '250', 'satuan_standar' => 'gram']],
        ], $ubah);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk Admin');
        $this->get('/login')->assertOk();
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/susenas')->assertRedirect('/login');
        $this->get('/admin/komoditas/create')->assertRedirect('/login');
        $this->post('/admin/komoditas', $this->data())->assertRedirect('/login');
        $this->assertDatabaseCount('komoditas', 0);
    }

    public function test_admin_bisa_login_dan_logout(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/admin');
        $this->get('/')->assertSee('Halaman Admin');
        $this->get('/admin')->assertOk()->assertSee('Buka Komoditas')->assertSee('Buka Susenas')->assertDontSee('Halaman Konversi');
        $this->get('/admin/susenas')->assertOk()->assertSee('Kembali')->assertDontSee('Komoditas');
        $this->get('/admin/komoditas')->assertOk()->assertSee('Kembali')->assertDontSee('Susenas');
        $this->get('/admin/riwayat')->assertNotFound();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_bisa_menambah_komoditas_dengan_foto(): void
    {
        $dir = storage_path('framework/testing/public-'.uniqid());
        File::ensureDirectoryExists($dir.'/images/komoditas');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/komoditas/create')->assertOk()->assertSee('Tambah Komoditas');

        // Alihkan folder public agar tes tidak menulis ke foto asli.
        $asli = public_path();
        $this->app->usePublicPath($dir);
        try {
            File::put($dir.'/a.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
            $this->post('/admin/komoditas', $this->data(['foto' => new UploadedFile($dir.'/a.png', 'a.png', 'image/png', null, true)]))
                ->assertSessionHasNoErrors()->assertRedirect('/admin/komoditas');
            $this->assertFileExists($dir.'/images/komoditas/'.Komoditas::sole()->foto);
        } finally {
            $this->app->usePublicPath($asli);
            File::deleteDirectory($dir);
        }

        $this->assertDatabaseHas('satuan_lokal', ['nama' => 'ikat', 'berat' => 250, 'satuan_standar' => 'gram']);
        $this->get('/admin/komoditas')->assertOk()->assertSee('Komoditas Uji');
        $this->get('/')->assertOk()->assertSee('Komoditas Uji');
    }

    public function test_data_tidak_valid_ditolak(): void
    {
        $this->actingAs(User::factory()->create());
        Komoditas::create(['nama' => 'Komoditas Uji']);

        $this->post('/admin/komoditas', $this->data())->assertSessionHasErrors('nama');
        $this->post('/admin/komoditas', $this->data(['nama' => 'Lain', 'satuan' => []]))->assertSessionHasErrors('satuan');
        $this->assertDatabaseCount('komoditas', 1);
    }

    public function test_konversi_hanya_menghitung_tanpa_menyimpan(): void
    {
        $komoditas = Komoditas::create(['nama' => 'Komoditas Uji', 'aktif' => true]);
        $satuan = $komoditas->satuan()->create(['nama' => 'ikat', 'berat' => 250, 'satuan_standar' => 'gram']);

        $this->postJson('/konversi', ['komoditas_id' => $komoditas->id, 'satuan_lokal_id' => $satuan->id, 'volume' => 2])
            ->assertOk()
            ->assertJson(['komoditas' => 'Komoditas Uji', 'satuan_lokal' => 'ikat', 'hasil' => '500', 'satuan_standar' => 'gram']);
        $this->assertFalse(Schema::hasTable('konversi'));
    }
}
