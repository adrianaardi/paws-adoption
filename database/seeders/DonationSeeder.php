<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;
use Carbon\Carbon;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        Donation::truncate(); // optional: clears old data to avoid duplicates

        $donations = [
            // JAN
            [
                'donor_name'     => 'Aisyah Rahman',
                'email'          => 'aisyah@gmail.com',
                'amount'         => 120.00,
                'purpose'        => 'Medical Treatment',
                'payment_method' => 'Bank Transfer',
                'note'           => 'For injured rescue cats.',
                'created_at'     => Carbon::now()->subMonths(11),
                'updated_at'     => Carbon::now()->subMonths(11),
            ],

            // FEB
            [
                'donor_name'     => 'Anonymous',
                'email'          => 'anonymous@donor.com',
                'amount'         => 60.00,
                'purpose'        => 'Food Supplies',
                'payment_method' => 'Cash',
                'note'           => null,
                'created_at'     => Carbon::now()->subMonths(10),
                'updated_at'     => Carbon::now()->subMonths(10),
            ],

            // MAR
            [
                'donor_name'     => 'Daniel Lee',
                'email'          => 'daniel@gmail.com',
                'amount'         => 200.00,
                'purpose'        => 'Emergency Rescue',
                'payment_method' => 'External Online Transfer',
                'note'           => 'Hope this helps!',
                'created_at'     => Carbon::now()->subMonths(9),
                'updated_at'     => Carbon::now()->subMonths(9),
            ],

            // APR
            [
                'donor_name'     => 'Nur Aina',
                'email'          => 'aina@gmail.com',
                'amount'         => 90.00,
                'purpose'        => 'Shelter Maintenance',
                'payment_method' => 'Fundraising Event',
                'note'           => 'Keep going 💙',
                'created_at'     => Carbon::now()->subMonths(8),
                'updated_at'     => Carbon::now()->subMonths(8),
            ],

            // MAY
            [
                'donor_name'     => 'Anonymous',
                'email'          => 'anon2@donor.com',
                'amount'         => 40.00,
                'purpose'        => 'General Fund',
                'payment_method' => 'Cash',
                'note'           => null,
                'created_at'     => Carbon::now()->subMonths(7),
                'updated_at'     => Carbon::now()->subMonths(7),
            ],

            // JUN
            [
                'donor_name'     => 'Hafiz Ahmad',
                'email'          => 'hafiz@gmail.com',
                'amount'         => 300.00,
                'purpose'        => 'Medical Treatment',
                'payment_method' => 'Bank Transfer',
                'note'           => 'For surgery costs.',
                'created_at'     => Carbon::now()->subMonths(6),
                'updated_at'     => Carbon::now()->subMonths(6),
            ],

            // JUL
            [
                'donor_name'     => 'Siti Khadijah',
                'email'          => 'siti@gmail.com',
                'amount'         => 75.00,
                'purpose'        => 'Food Supplies',
                'payment_method' => 'Cash',
                'note'           => null,
                'created_at'     => Carbon::now()->subMonths(5),
                'updated_at'     => Carbon::now()->subMonths(5),
            ],

            // AUG
            [
                'donor_name'     => 'Anonymous',
                'email'          => 'anon3@donor.com',
                'amount'         => 150.00,
                'purpose'        => 'Emergency Rescue',
                'payment_method' => 'External Online Transfer',
                'note'           => 'For flood rescue.',
                'created_at'     => Carbon::now()->subMonths(4),
                'updated_at'     => Carbon::now()->subMonths(4),
            ],

            // SEP
            [
                'donor_name'     => 'Farah Nabila',
                'email'          => 'farah@gmail.com',
                'amount'         => 110.00,
                'purpose'        => 'Shelter Maintenance',
                'payment_method' => 'Bank Transfer',
                'note'           => null,
                'created_at'     => Carbon::now()->subMonths(3),
                'updated_at'     => Carbon::now()->subMonths(3),
            ],

            // OCT
            [
                'donor_name'     => 'Anonymous',
                'email'          => 'anon4@donor.com',
                'amount'         => 55.00,
                'purpose'        => 'General Fund',
                'payment_method' => 'Cash',
                'note'           => null,
                'created_at'     => Carbon::now()->subMonths(2),
                'updated_at'     => Carbon::now()->subMonths(2),
            ],

            // NOV
            [
                'donor_name'     => 'Amir Zikri',
                'email'          => 'amir@gmail.com',
                'amount'         => 220.00,
                'purpose'        => 'Medical Treatment',
                'payment_method' => 'Fundraising Event',
                'note'           => 'For vaccination drive.',
                'created_at'     => Carbon::now()->subMonth(),
                'updated_at'     => Carbon::now()->subMonth(),
            ],

            // DEC (recent)
            [
                'donor_name'     => 'Anonymous',
                'email'          => 'anon5@donor.com',
                'amount'         => 95.00,
                'purpose'        => 'Food Supplies',
                'payment_method' => 'Cash',
                'note'           => 'End of year support.',
                'created_at'     => Carbon::now()->subDays(7),
                'updated_at'     => Carbon::now()->subDays(7),
            ],
        ];

        Donation::insert($donations);
    }
}