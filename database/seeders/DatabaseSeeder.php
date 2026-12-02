<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Event;
use App\Models\Product;
use App\Models\User;
use App\Models\VoteLog;
use App\Services\VotingSalesService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database idempotently.
     */
    public function run(): void
    {
        $demoVoter = User::firstOrCreate(
            ['email' => 'voter@ajakmain.id'],
            [
                'name' => 'Demo Voter AjakMain',
                'password' => 'password',
                'vote_balance' => 10,
                'role' => 'voter',
            ]
        );

        if (Event::count() > 0) {
            if (VoteLog::count() === 0) {
                $redeemedTokens = \App\Models\BallotToken::query()
                    ->where('is_redeemed', true)
                    ->whereNotNull('redeemed_candidate_id')
                    ->with('transaction')
                    ->get();

                foreach ($redeemedTokens as $token) {
                    $tx = $token->transaction;
                    $supporter = $tx
                        ? User::firstOrCreate(
                            ['email' => $tx->buyer_email],
                            ['name' => $tx->buyer_name, 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']
                        )
                        : $demoVoter;

                    VoteLog::create([
                        'user_id' => $supporter->id,
                        'event_id' => $token->event_id,
                        'candidate_id' => $token->redeemed_candidate_id,
                        'votes_cast' => $token->vote_value,
                    ]);
                }
            }

            return;
        }

        $event = Event::create([
            'title' => 'Surabaya Youth & Community Creator Award 2026',
            'slug' => 'surabaya-youth-community-creator-award-2026',
            'description' => 'Ajang apresiasi kreator muda, komunitas olahraga, dan pegiat lifestyle Surabaya persembahan AjakMain x Inlife Surabaya. Dukung jagoanmu lewat paket ballot, bundling Telkomsel & by.U, atau tiket event resmi!',
            'banner_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1600&q=80',
            'status' => 'active',
            'starts_at' => '2026-12-01 00:00:00',
            'ends_at' => '2026-12-20 23:59:59',
        ]);

        $candidatesData = [
            [
                'candidate_number' => '01',
                'name' => 'Raka Pratama',
                'tagline' => 'Founder Komunitas Lari Pagi SBY',
                'bio' => 'Mengajak ratusan anak muda Surabaya rutin lari santai setiap akhir pekan di kawasan Taman Bungkul dan Tunjungan.',
                'photo_url' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'candidate_number' => '02',
                'name' => 'Nadya Putri',
                'tagline' => 'Konten Kreator Kuliner & Kopi',
                'bio' => 'Mengulas kedai kopi independen dan kuliner UMKM tersembunyi di Surabaya lewat video singkat yang hangat dan jujur.',
                'photo_url' => 'https://images.unsplash.com/photo-1548142813-c348350df52b?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'candidate_number' => '03',
                'name' => 'Dimas Saputra',
                'tagline' => 'Kapten Futsal & Streetball',
                'bio' => 'Aktif menggerakkan sesi mabar futsal dan turnamen persahabatan lintas kampus di Surabaya Timur sejak 2023.',
                'photo_url' => 'https://images.unsplash.com/photo-1542909168-82c3e7fdca5c?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'candidate_number' => '04',
                'name' => 'Aurelia Tan',
                'tagline' => 'Ilustrator & Zine Maker',
                'bio' => 'Menginisiasi pop-up market dan workshop zine bulanan untuk ilustrator serta kreator cetak independen di Surabaya.',
                'photo_url' => 'https://images.unsplash.com/photo-1515077678510-ce3bdf418862?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'candidate_number' => '05',
                'name' => 'Fajar Nugroho',
                'tagline' => 'Fotografer Jalanan Tunjungan',
                'bio' => 'Mendokumentasikan keseharian kota Surabaya dengan kamera analog dan rutin menggelar photo walk terbuka tiap bulan.',
                'photo_url' => 'https://images.unsplash.com/photo-1540569014015-19a7be504e3a?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'candidate_number' => '06',
                'name' => 'Kezia Wijaya',
                'tagline' => 'Host Boardgame & Hangout',
                'bio' => 'Membangun ruang nongkrong sehat bagi komunitas boardgame, trivia night, dan networking kreatif anak muda Surabaya.',
                'photo_url' => 'https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $candidates = [];
        foreach ($candidatesData as $item) {
            $candidates[] = Candidate::create(array_merge($item, [
                'event_id' => $event->id,
                'total_votes' => 0,
            ]));
        }

        // 3 Ballot Packages
        $ballotStarter = Product::create([
            'event_id' => $event->id,
            'name' => 'Paket Ballot Starter',
            'type' => Product::TYPE_BALLOT_PACKAGE,
            'description' => 'Isi +10 Saldo Suara ke akun kamu secara instan.',
            'price' => 10000,
            'ballot_yield' => 10,
            'is_active' => true,
        ]);

        $ballotBoost = Product::create([
            'event_id' => $event->id,
            'name' => 'Paket Ballot Boost',
            'type' => Product::TYPE_BALLOT_PACKAGE,
            'description' => 'Paket favorit komunitas dengan +50 Saldo Suara lebih hemat.',
            'price' => 45000,
            'ballot_yield' => 50,
            'is_active' => true,
        ]);

        $ballotSultan = Product::create([
            'event_id' => $event->id,
            'name' => 'Paket Ballot Superfan',
            'type' => Product::TYPE_BALLOT_PACKAGE,
            'description' => 'Dorongan maksimal +100 Saldo Suara untuk mengamankan posisi puncak.',
            'price' => 85000,
            'ballot_yield' => 100,
            'is_active' => true,
        ]);

        // 3 Partner Telkomsel / by.U & Event Ticket Products
        Product::create([
            'event_id' => $event->id,
            'name' => 'by.U Unlimited Bisa-Bisanya (3 GB + Unlimited)',
            'type' => Product::TYPE_MERCH_PRODUCT,
            'description' => 'Kartu & paket internet by.U Kuota Utama 3 GB + Unlimited 30 hari tanpa batas + bonus +35 Saldo Suara.',
            'price' => 35000,
            'ballot_yield' => 35,
            'image_url' => '/images/products/byu-unlimited.jpg',
            'is_active' => true,
        ]);

        $merchSimpati = Product::create([
            'event_id' => $event->id,
            'name' => 'SIMPATI Plus+ Promo Spesial Akhir Tahun',
            'type' => Product::TYPE_MERCH_PRODUCT,
            'description' => 'Special price Rp 10.000: bonus kuota 1 GB, Prime Video Mobile 30 hari, 60 menit telepon, & voucher merchant + bonus +10 Saldo Suara.',
            'price' => 10000,
            'ballot_yield' => 10,
            'image_url' => '/images/products/simpati-plus.jpg',
            'is_active' => true,
        ]);

        $merchPialaByu = Product::create([
            'event_id' => $event->id,
            'name' => 'Tiket Nonton Piala by.U',
            'type' => Product::TYPE_MERCH_PRODUCT,
            'description' => 'Tiket nonton resmi turnamen futsal Piala by.U Surabaya dengan akses tribun supporter + bonus +50 Saldo Suara.',
            'price' => 50000,
            'ballot_yield' => 50,
            'image_url' => '/images/products/tiket-piala-byu.jpg',
            'is_active' => true,
        ]);

        // Seed supporter users for realistic initial sales & vote logs
        $supporters = [
            User::firstOrCreate(['email' => 'naufal.rizky@example.com'], ['name' => 'Naufal Rizky', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
            User::firstOrCreate(['email' => 'salsabila.putri@example.com'], ['name' => 'Salsabila Putri', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
            User::firstOrCreate(['email' => 'bagas.pratama@example.com'], ['name' => 'Bagas Pratama', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
            User::firstOrCreate(['email' => 'vina.maharani@example.com'], ['name' => 'Vina Maharani', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
            User::firstOrCreate(['email' => 'gilang.ramadhan@example.com'], ['name' => 'Gilang Ramadhan', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
            User::firstOrCreate(['email' => 'anisa.rahma@example.com'], ['name' => 'Anisa Rahma', 'password' => 'password', 'vote_balance' => 0, 'role' => 'voter']),
        ];

        $service = app(VotingSalesService::class);

        $initialOrders = [
            [$supporters[0], $ballotSultan, 1, $candidates[1], now()->subMinutes(12)],
            [$supporters[1], $ballotBoost, 2, $candidates[0], now()->subMinutes(27)],
            [$supporters[2], $ballotBoost, 1, $candidates[2], now()->subMinutes(45)],
            [$supporters[3], $merchPialaByu, 1, $candidates[3], now()->subHours(1)],
            [$supporters[4], $merchSimpati, 1, $candidates[4], now()->subHours(2)],
            [$supporters[5], $ballotStarter, 1, $candidates[5], now()->subHours(3)],
        ];

        foreach ($initialOrders as [$buyer, $product, $qty, $candidate, $timestamp]) {
            $tx = $service->createTransaction($product, $buyer->name, $buyer->email, $qty, $candidate->id, $buyer);
            $token = $service->confirmPayment($tx);
            $voteLog = $service->castVote($buyer, $candidate->id, $token->vote_value);
            $voteLog->forceFill(['created_at' => $timestamp, 'updated_at' => $timestamp])->save();
        }

        // Ensure demoVoter retains exact 10 initial balance
        $demoVoter->update(['vote_balance' => 10]);
    }
}
