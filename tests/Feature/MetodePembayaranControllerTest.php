<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MetodePembayaranControllerTest extends TestCase
{
    public function test_admin_can_create_payment_method_when_icon_is_omitted(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('kasir');
            $table->string('jabatan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('metode_pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('id_metode')->unique();
            $table->string('kode')->unique();
            $table->string('nama_metode');
            $table->string('icon')->default('bi-wallet2');
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('metode-pembayaran.index'))
            ->post(route('metode-pembayaran.store'), [
                'kode' => 'tunai',
                'nama_metode' => 'Tunai',
            ]);

        $response->assertRedirect(route('metode-pembayaran.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('metode_pembayaran', [
            'kode' => 'tunai',
            'nama_metode' => 'Tunai',
            'icon' => 'bi-wallet2',
            'is_active' => true,
        ]);
    }
}
