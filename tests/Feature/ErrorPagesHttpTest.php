<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ErrorPagesHttpTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Testing untuk 404 error
     */
    public function test_error_page_404()
    {
        $response = $this->get('/this-is-a-route-that-will-not-be-found');

        $response->assertStatus(404);

        $response->assertSee('404 error');
    }

    /**
     * Testing untuk 500 error
     */
    public function test_error_page_500()
    {
        $response = $this->get('/picu-error-500');

        $response->assertStatus(500);

        $response->assertSee('Internal Server Error');
    }

    /**
     * Testing untuk rate limiting pada form unggah arsip
     */
    public function test_rate_limit_form_unggah_arsip()
    {
        $user = User::factory()->create([
            'email' => 'admin.ft@mail.umy.ac.id',
            'password' => bcrypt('password'), // Selalu hash password
        ]);

        $this->actingAs($user);

        $kategori = Kategori::factory()->create();
        $file = UploadedFile::fake()->create('dokumen-tes.pdf', 1024);
        $validPayload = [
            'kategori_id' => $kategori->id,
            'file' => $file,
        ];
        $limit = 50;
        for ($i = 0; $i < $limit; $i++) {
            $response = $this->post(route('arsip.store'), $validPayload);

            // Assert (Penegasan) - Pastikan setiap permintaan berhasil (redirect dengan session success).
            $response->assertStatus(302); // Redirect setelah berhasil
            $response->assertSessionHas('success');
            $response->assertSessionHasNoErrors();
        }
        $response = $this->post(route('arsip.store'), $validPayload);
        $response->assertStatus(302); // Ditolak dan di-redirect kembali
        $response->assertSessionHas('error', 'Anda telah melampaui batas permintaan, coba lagi dalam 2 menit.');
        $response->assertSessionMissing('success');
    }
}
