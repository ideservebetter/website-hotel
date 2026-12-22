<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerReservasiPembayaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_dashboard_and_create_reservasi_then_confirm_pembayaran(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $kamar = Kamar::create([
            'no_kamar' => 101,
            'tipe_kamar' => 'Deluxe',
            'harga' => 500000,
            'fasilitas' => 'AC, TV, WiFi',
            'status' => 'tersedia',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Customer');

        $this->actingAs($customer)
            ->get(route('customer.reservasi.create'))
            ->assertOk()
            ->assertSee('Form Reservasi Kamar');

        $checkin = now()->addDay()->toDateString();
        $checkout = now()->addDays(3)->toDateString();

        $response = $this->actingAs($customer)->post(route('customer.reservasi.store'), [
            'kamar_id' => $kamar->id,
            'tanggal_checkin' => $checkin,
            'tanggal_checkout' => $checkout,
        ]);

        $reservasi = Reservasi::firstOrFail();
        $pembayaran = Pembayaran::firstOrFail();

        $response->assertRedirect(route('customer.pembayaran.show', $pembayaran->id));

        $this->assertSame('pending', $reservasi->status);
        $this->assertSame('terisi', $kamar->fresh()->status);
        $this->assertSame('belum_bayar', $pembayaran->status_pembayaran);
        $this->assertEquals(1000000.0, (float) $pembayaran->total_tagihan);

        $this->actingAs($customer)
            ->get(route('customer.pembayaran.show', $pembayaran->id))
            ->assertOk()
            ->assertSee('Pembayaran Reservasi');

        $confirmResponse = $this->actingAs($customer)->post(route('customer.pembayaran.konfirmasi', $pembayaran->id), [
            'metode' => 'Transfer Bank',
        ]);

        $confirmResponse->assertRedirect(route('customer.pembayaran.show', $pembayaran->id));

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame('berhasil', $pembayaran->status_pembayaran);
        $this->assertSame('Transfer Bank', $pembayaran->metode);
        $this->assertNotNull($pembayaran->tanggal_bayar);
        $this->assertSame('dikonfirmasi', $reservasi->status);
        $this->assertDatabaseHas('riwayat_transaksis', [
            'pembayaran_id' => $pembayaran->id,
            'total_tagihan' => 1000000,
            'status_trans' => true,
        ]);
    }

    public function test_non_customer_cannot_access_customer_routes(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }
}
