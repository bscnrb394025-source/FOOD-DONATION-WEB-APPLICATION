<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Donor;
use App\Models\Recipient;
use App\Models\Donation;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0700000000',
            'location' => 'Nairobi',
            'is_verified' => true,
        ]);

        $donorUser = User::create([
            'name' => 'Demo Donor',
            'email' => 'donor@example.com',
            'password' => Hash::make('password'),
            'role' => 'donor',
            'phone' => '0711111111',
            'location' => 'Nairobi',
            'is_verified' => true,
        ]);
        $donor = Donor::create(['user_id' => $donorUser->user_id, 'donor_type' => 'business']);

        $recipientUser = User::create([
            'name' => 'Demo Recipient',
            'email' => 'recipient@example.com',
            'password' => Hash::make('password'),
            'role' => 'recipient',
            'phone' => '0722222222',
            'location' => 'Nairobi',
            'is_verified' => true,
        ]);
        Recipient::create([
            'user_id' => $recipientUser->user_id,
            'organisation_name' => 'Demo Community Centre',
            'need_category' => 'Vegetables',
        ]);

        $ngoUser = User::create([
            'name' => 'Demo NGO',
            'email' => 'ngo@example.com',
            'password' => Hash::make('password'),
            'role' => 'ngo',
            'phone' => '0733333333',
            'location' => 'Nairobi',
            'is_verified' => true,
        ]);
        Recipient::create([
            'user_id' => $ngoUser->user_id,
            'organisation_name' => 'Demo Food NGO',
            'need_category' => 'General',
        ]);

        Donation::create([
            'donor_id' => $donor->donor_id,
            'food_type' => 'Vegetables',
            'quantity' => 50,
            'unit' => 'kg',
            'description' => 'Fresh surplus vegetables for community distribution.',
            'expiry_date' => now()->addDays(3)->toDateString(),
            'location' => 'Nairobi',
            'status' => 'pledged',
            'date_posted' => now(),
        ]);
    }
}
