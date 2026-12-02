<?php

namespace Tests\Feature;

use App\Models\BallotToken;
use App\Models\Candidate;
use App\Models\Event;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VoteLog;
use App\Services\VotingSalesService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class VotingSalesFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_creates_demo_voter_with_ten_balance(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Event::count());
        $this->assertSame(6, Candidate::count());
        $this->assertSame(3, Product::ballotPackages()->count());
        $this->assertSame(3, Product::merchProducts()->count());
        $this->assertSame(6, Transaction::where('payment_status', Transaction::STATUS_PAID)->count());
        $this->assertSame(6, VoteLog::count());

        $demoVoter = User::where('email', 'voter@ajakmain.id')->firstOrFail();
        $this->assertSame(10, $demoVoter->vote_balance);
        $this->assertSame('voter', $demoVoter->role);
    }

    public function test_homepage_and_sales_dashboard_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('AjakMain Vote')
            ->assertSee('Surabaya Youth & Community Creator Award 2026')
            ->assertSee('Periode Voting: 1 Des 2026 – 20 Des 2026')
            ->assertSee('Sedang Berlangsung')
            ->assertSee('Peringkat & Nominasi Kandidat')
            ->assertSee('Peringkat #1')
            ->assertSee('Voting')
            ->assertSee('by.U Unlimited Bisa-Bisanya (3 GB + Unlimited)')
            ->assertSee('SIMPATI Plus+ Promo Spesial Akhir Tahun')
            ->assertSee('Tiket Nonton Piala by.U')
            ->assertSee('Live Update')
            ->assertSee('Demo Admin')
            ->assertSee('Masuk')
            ->assertDontSee('Masuk dengan Akun Demo');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Belum punya akun?')
            ->assertDontSee('AKUN DEMO EVALUATOR')
            ->assertDontSee('Masuk dengan Akun Demo');

        $this->get(route('admin.sales'))
            ->assertOk()
            ->assertSee('Total Omzet (Rp)')
            ->assertSee('Total Transaksi Sukses')
            ->assertSee('Paket Ballot vs Produk/Merch');
    }

    public function test_demo_voter_can_login_and_cast_vote_flow(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'voter@ajakmain.id',
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Saldo: 10 suara')
            ->assertSee('Keluar');

        $candidate = Candidate::firstOrFail();
        $initialVotes = $candidate->total_votes;

        $this->post(route('vote.cast'), [
            'candidate_id' => $candidate->id,
            'votes' => 4,
        ])->assertRedirect(route('home'))
          ->assertSessionHas('success');

        $demoVoter = User::where('email', 'voter@ajakmain.id')->firstOrFail();
        $candidate->refresh();

        $this->assertSame(6, $demoVoter->vote_balance);
        $this->assertSame($initialVotes + 4, $candidate->total_votes);
        $this->assertDatabaseHas('vote_logs', [
            'user_id' => $demoVoter->id,
            'candidate_id' => $candidate->id,
            'votes_cast' => 4,
        ]);
    }

    public function test_cast_vote_fails_when_balance_is_insufficient(): void
    {
        $this->seed(DatabaseSeeder::class);

        $demoVoter = User::where('email', 'voter@ajakmain.id')->firstOrFail();
        $candidate = Candidate::firstOrFail();

        $this->expectException(ValidationException::class);
        app(VotingSalesService::class)->castVote($demoVoter, $candidate->id, 15);
    }

    public function test_cast_vote_fails_outside_voting_period_and_ui_shows_closed(): void
    {
        $this->seed(DatabaseSeeder::class);

        $event = Event::firstOrFail();
        $event->update(['ends_at' => now()->subDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Voting Ditutup');

        $demoVoter = User::where('email', 'voter@ajakmain.id')->firstOrFail();
        $candidate = Candidate::firstOrFail();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Periode voting belum dimulai atau sudah berakhir.');
        app(VotingSalesService::class)->castVote($demoVoter, $candidate->id, 1);
    }

    public function test_top_up_via_ballot_package_and_merch_adds_to_user_vote_balance(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::factory()->create(['vote_balance' => 0, 'role' => 'voter']);
        $this->actingAs($user);

        // Channel 1: Ballot Package (50 * 2 = 100 suara)
        $package = Product::ballotPackages()->where('ballot_yield', 50)->firstOrFail();
        $this->post(route('checkout.store'), [
            'product_id' => $package->id,
            'quantity' => 2,
            'buyer_name' => $user->name,
            'buyer_email' => $user->email,
        ]);

        $tx1 = Transaction::latest('id')->firstOrFail();
        $this->assertSame($user->id, $tx1->user_id);

        $this->post(route('invoice.pay', $tx1->invoice_code))
            ->assertRedirect(route('invoice.show', $tx1->invoice_code))
            ->assertSessionHas('success', 'Pembayaran Berhasil! +100 Suara telah ditambahkan ke Saldo Suara kamu.');

        $user->refresh();
        $this->assertSame(100, $user->vote_balance);

        // Payment confirmation must be idempotent
        app(VotingSalesService::class)->confirmPayment($tx1->fresh());
        $user->refresh();
        $this->assertSame(100, $user->vote_balance);

        // Channel 2: Merch Product (+35 suara)
        $merch = Product::merchProducts()->where('ballot_yield', 35)->firstOrFail();
        $this->post(route('checkout.store'), [
            'product_id' => $merch->id,
            'quantity' => 1,
            'buyer_name' => $user->name,
            'buyer_email' => $user->email,
        ]);

        $tx2 = Transaction::latest('id')->firstOrFail();
        $this->post(route('invoice.pay', $tx2->invoice_code));

        $user->refresh();
        $this->assertSame(135, $user->vote_balance);
        $this->assertMatchesRegularExpression('/^AJK-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $tx2->ballotToken->token_code);

        $this->get(route('invoice.show', $tx2->invoice_code))
            ->assertOk()
            ->assertSee('Gunakan Saldo untuk Vote');
    }

    public function test_guest_is_redirected_to_login_for_checkout_and_vote(): void
    {
        $this->seed(DatabaseSeeder::class);
        $candidate = Candidate::firstOrFail();
        $package = Product::ballotPackages()->firstOrFail();

        $this->post(route('vote.cast'), [
            'candidate_id' => $candidate->id,
            'votes' => 1,
        ])->assertRedirect(route('login'));

        $this->post(route('checkout.store'), [
            'product_id' => $package->id,
            'quantity' => 1,
        ])->assertRedirect(route('login'));
    }

    public function test_register_login_and_logout_flow(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat Akun Pemilih');

        $this->post(route('register.store'), [
            'name' => 'New Voter',
            'email' => 'newvoter@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'newvoter@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_admin_can_add_candidate_and_product(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('admin.candidates.store'), [
            'candidate_number' => '07',
            'name' => 'Surabaya Creative Hub',
            'tagline' => 'Ruang Kolaborasi Pemuda',
        ])->assertRedirect(route('admin.sales'));

        $this->assertDatabaseHas('candidates', [
            'candidate_number' => '07',
            'name' => 'Surabaya Creative Hub',
        ]);

        $this->post(route('admin.products.store'), [
            'name' => 'Hoodie AjakMain',
            'type' => Product::TYPE_MERCH_PRODUCT,
            'price' => 195000,
            'ballot_yield' => 150,
        ])->assertRedirect(route('admin.sales'));

        $this->assertDatabaseHas('products', [
            'name' => 'Hoodie AjakMain',
            'price' => 195000,
            'ballot_yield' => 150,
        ]);
    }

    public function test_admin_can_edit_and_delete_candidate_and_product(): void
    {
        $this->seed(DatabaseSeeder::class);

        $candidate = Candidate::firstOrFail();

        $this->put(route('admin.candidates.update', $candidate), [
            'candidate_number' => '99',
            'name' => 'Raka Pratama Updated',
            'tagline' => 'Founder Komunitas Lari SBY',
            'bio' => 'Bio diperbarui lewat admin.',
            'photo_url' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=600&q=80',
        ])->assertRedirect(route('admin.sales'))
          ->assertSessionHas('success');

        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'candidate_number' => '99',
            'name' => 'Raka Pratama Updated',
        ]);

        $this->delete(route('admin.candidates.destroy', $candidate))
            ->assertRedirect(route('admin.sales'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);

        // Product edit supports local /images/... path and active toggle
        $byu = Product::where('name', 'by.U Unlimited Bisa-Bisanya (3 GB + Unlimited)')->firstOrFail();

        $this->put(route('admin.products.update', $byu), [
            'name' => 'by.U Unlimited Promo',
            'type' => Product::TYPE_MERCH_PRODUCT,
            'price' => 36000,
            'ballot_yield' => 40,
            'image_url' => '/images/products/byu-unlimited.jpg',
            'description' => 'Updated desc',
            'is_active' => '1',
        ])->assertRedirect(route('admin.sales'))
          ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $byu->id,
            'name' => 'by.U Unlimited Promo',
            'price' => 36000,
            'ballot_yield' => 40,
        ]);

        // Unused product gets deleted; product with transactions gets deactivated safely
        $this->delete(route('admin.products.destroy', $byu))
            ->assertRedirect(route('admin.sales'));
        $this->assertDatabaseMissing('products', ['id' => $byu->id]);

        $usedProduct = Product::whereHas('transactions')->firstOrFail();
        $this->delete(route('admin.products.destroy', $usedProduct))
            ->assertRedirect(route('admin.sales'));
        $this->assertDatabaseHas('products', [
            'id' => $usedProduct->id,
            'is_active' => false,
        ]);
    }
}
