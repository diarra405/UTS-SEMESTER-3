<?php

namespace Tests\Feature;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BiodataPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_biodata(): void
    {
        $this->get('/biodata')->assertRedirect('/login');
        $this->get('/biodata/create')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@ppm.ac.id',
            'password' => Hash::make('password'),
        ]);

        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'admin@ppm.ac.id',
            'password' => 'password',
        ])->assertRedirect('/biodata');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_invalid_login_returns_error_and_preserves_email(): void
    {
        User::factory()->create([
            'email' => 'admin@ppm.ac.id',
            'password' => Hash::make('password'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@ppm.ac.id',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_crud_biodata_with_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        // Create
        $foto = UploadedFile::fake()->create('profil.jpg', 100, 'image/jpeg');
        $this->post('/biodata', [
            'nim' => '2210512099',
            'nama_lengkap' => 'Budi Santoso',
            'program_studi' => 'TI',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2004-03-10',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Raya Bogor No. 1',
            'foto' => $foto,
        ])->assertRedirect(route('biodata.index'));

        $biodata = Biodata::where('nim', '2210512099')->firstOrFail();
        Storage::disk('public')->assertExists($biodata->foto);

        // Read
        $this->get(route('biodata.index'))->assertOk()->assertSee('Budi Santoso');
        $this->get(route('biodata.show', $biodata))->assertOk()->assertSee('2210512099');

        // Update (same NIM should pass unique rule)
        $this->put(route('biodata.update', $biodata), [
            'nim' => '2210512099',
            'nama_lengkap' => 'Budi Santoso Updated',
            'program_studi' => 'SI',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2004-03-10',
            'no_hp' => '081234567899',
            'alamat' => 'Jl. Baru No. 2',
        ])->assertRedirect(route('biodata.index'));

        $this->assertDatabaseHas('biodatas', [
            'id' => $biodata->id,
            'nama_lengkap' => 'Budi Santoso Updated',
            'program_studi' => 'SI',
        ]);

        // Delete
        $fotoPath = $biodata->foto;
        $this->delete(route('biodata.destroy', $biodata))->assertRedirect(route('biodata.index'));
        $this->assertDatabaseMissing('biodatas', ['id' => $biodata->id]);
        Storage::disk('public')->assertMissing($fotoPath);
    }
}
