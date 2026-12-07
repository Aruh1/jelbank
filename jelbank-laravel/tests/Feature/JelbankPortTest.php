<?php

namespace Tests\Feature;

use App\Models\JenisMinyak;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Support\Format;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class JelbankPortTest extends TestCase
{
    use RefreshDatabase;

    private function nasabah(int $saldo = 0): Nasabah
    {
        return Nasabah::create([
            'nama' => 'Uji Nasabah',
            'email' => 'uji-' . Str::lower(Str::random(8)) . '@example.com',
            'password' => Str::random(12),
            'no_hp' => '081234567890',
            'saldo' => $saldo,
            'tgl_daftar' => Carbon::today(),
        ]);
    }

    private function setoran(Nasabah $nasabah, int $saldoMasuk, int $idJenis = 1, float $volume = 2): Setoran
    {
        return Setoran::create([
            'id_nasabah' => $nasabah->id_nasabah,
            'id_jenis' => $idJenis,
            'no_transaksi' => 'JB-' . Str::upper(Str::random(12)),
            'volume' => $volume,
            'saldo_masuk' => $saldoMasuk,
            'tanggal' => Carbon::today(),
            'status' => 'Berhasil',
        ]);
    }

    public function test_welcome_page_is_public_and_shows_exchange_rates(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tukar minyak jelantah')
            ->assertSee('Rp 3.000');
    }

    public function test_registration_page_is_available(): void
    {
        $this->get('/register')->assertOk()->assertSee('Daftar');
    }

    public function test_registration_creates_account_with_zero_balance_and_today_date(): void
    {
        $password = Str::random(12);

        $this->post('/register', [
            'nama' => 'Nasabah Baru',
            'email' => 'baru@example.com',
            'hp' => '081234567890',
            'password' => $password,
            'password_confirmation' => $password,
            'setuju' => '1',
        ])->assertRedirect('/login');

        $akun = Nasabah::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame(0, (int) $akun->saldo);
        $this->assertTrue($akun->tgl_daftar->isSameDay(Carbon::today()));
        $this->assertTrue(Hash::check($password, $akun->password));
    }

    public function test_registration_rejects_missing_terms_agreement(): void
    {
        $password = Str::random(12);

        $this->post('/register', [
            'nama' => 'Nasabah Baru',
            'email' => 'baru@example.com',
            'hp' => '081234567890',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors('setuju');

        $this->assertDatabaseMissing('tb_nasabah', ['email' => 'baru@example.com']);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        $this->nasabah();
        $password = Str::random(12);

        $this->post('/register', [
            'nama' => 'Nasabah Baru',
            'email' => Nasabah::first()->email,
            'hp' => '081234567890',
            'password' => $password,
            'password_confirmation' => $password,
            'setuju' => '1',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_rejects_short_password_and_mismatch(): void
    {
        $this->post('/register', [
            'nama' => 'Nasabah Baru',
            'email' => 'baru@example.com',
            'hp' => '081234567890',
            'password' => 'pendek',
            'password_confirmation' => 'bedasekali',
            'setuju' => '1',
        ])->assertSessionHasErrors(['password']);
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_shows_balance_summary_and_latest_receipt(): void
    {
        $nasabah = $this->nasabah(9000);
        $setoran = $this->setoran($nasabah, 9000);

        $this->actingAs($nasabah)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Rp 9.000')
            ->assertSee($setoran->no_transaksi)
            ->assertSee('Jelantah bersih');
    }

    public function test_setoran_create_calculates_balance_from_database_price(): void
    {
        $nasabah = $this->nasabah();

        $this->actingAs($nasabah)
            ->post('/setoran', ['jenis' => 1, 'volume' => '2,5'])
            ->assertRedirect('/setoran');

        $setoran = Setoran::where('id_nasabah', $nasabah->id_nasabah)->firstOrFail();
        $this->assertSame(7500, (int) $setoran->saldo_masuk);
        $this->assertMatchesRegularExpression('/^JB-\d{6}-\d{4}$/', $setoran->no_transaksi);
        $this->assertSame(7500, (int) $nasabah->fresh()->saldo);
    }

    public function test_setoran_store_route_alias_accepts_comma_volume(): void
    {
        $nasabah = $this->nasabah();

        $this->actingAs($nasabah)
            ->post('/setoran/store', ['jenis' => 1, 'volume' => '1,5'])
            ->assertRedirect('/setoran');

        $setoran = Setoran::where('id_nasabah', $nasabah->id_nasabah)->firstOrFail();
        $this->assertSame(4500, (int) $setoran->saldo_masuk);
    }

    public function test_setoran_create_rejects_volume_outside_range(): void
    {
        $nasabah = $this->nasabah();

        $this->actingAs($nasabah)
            ->post('/setoran', ['jenis' => 1, 'volume' => 101])
            ->assertSessionHasErrors('volume');

        $this->assertSame(0, Setoran::count());
    }

    public function test_setoran_update_adjusts_balance_by_difference(): void
    {
        $nasabah = $this->nasabah(9000);
        $setoran = $this->setoran($nasabah, 9000);

        $this->actingAs($nasabah)
            ->put('/setoran/update/' . $setoran->id_setoran, ['jenis' => 1, 'volume' => 1])
            ->assertRedirect('/setoran');

        $this->assertSame(3000, (int) $setoran->fresh()->saldo_masuk);
        $this->assertSame(3000, (int) $nasabah->fresh()->saldo);
    }

    public function test_setoran_update_is_rejected_when_it_would_make_balance_negative(): void
    {
        $nasabah = $this->nasabah(0);
        $setoran = $this->setoran($nasabah, 9000);

        $this->actingAs($nasabah)
            ->put('/setoran/update/' . $setoran->id_setoran, ['jenis' => 1, 'volume' => 1])
            ->assertRedirect('/setoran')
            ->assertSessionHas('error');

        $this->assertSame(9000, (int) $setoran->fresh()->saldo_masuk);
        $this->assertSame(0, (int) $nasabah->fresh()->saldo);
    }

    public function test_setoran_delete_reverses_balance(): void
    {
        $nasabah = $this->nasabah(9000);
        $setoran = $this->setoran($nasabah, 9000);

        $this->actingAs($nasabah)
            ->delete('/setoran/destroy/' . $setoran->id_setoran)
            ->assertRedirect('/setoran');

        $this->assertDatabaseMissing('tb_setoran', ['id_setoran' => $setoran->id_setoran]);
        $this->assertSame(0, (int) $nasabah->fresh()->saldo);
    }

    public function test_setoran_list_shows_only_own_records(): void
    {
        $nasabah = $this->nasabah();
        $milikSendiri = $this->setoran($nasabah, 3000, 1, 1);
        $milikOrangLain = $this->setoran($this->nasabah(), 6000, 1, 2);

        $this->actingAs($nasabah)
            ->get('/setoran')
            ->assertOk()
            ->assertSee($milikSendiri->no_transaksi)
            ->assertDontSee($milikOrangLain->no_transaksi);
    }

    public function test_setoran_pdf_routes_return_pdf(): void
    {
        $nasabah = $this->nasabah(9000);
        $setoran = $this->setoran($nasabah, 9000);

        $this->actingAs($nasabah)
            ->get('/setoran/cetak')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($nasabah)
            ->get('/setoran/struk/' . $setoran->id_setoran)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_setoran_struk_pdf_rejects_other_customers_records(): void
    {
        $setoran = $this->setoran($this->nasabah(), 9000);

        $this->actingAs($this->nasabah())
            ->get('/setoran/struk/' . $setoran->id_setoran)
            ->assertRedirect('/setoran');
    }

    public function test_pencairan_pdf_route_returns_pdf(): void
    {
        $nasabah = $this->nasabah(46000);

        $this->actingAs($nasabah)
            ->get('/pencairan/cetak')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_format_helpers_match_native_jelbank(): void
    {
        $this->assertSame('Rp 46.000', rupiah(46000));
        $this->assertSame('26 Sep 2026', tanggalIndo('2026-09-26'));
        $this->assertSame('3', formatLiter(3));
        $this->assertSame('2,5', formatLiter(2.5));
        $this->assertSame('**** **** 4417', maskNomor('1231 1231 4417'));
    }

    public function test_support_format_class_matches_native_jelbank(): void
    {
        $this->assertSame('Rp 46.000', Format::rupiah(46000));
        $this->assertSame('26 Sep 2026', Format::tanggalIndo('2026-09-26'));
        $this->assertSame('3', Format::liter(3));
        $this->assertSame('2,5', Format::liter(2.5));
    }
}
