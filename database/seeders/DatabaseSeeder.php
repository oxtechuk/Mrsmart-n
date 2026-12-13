<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CoreSetupSeeder::class,
            RolesSeeder::class,
            YearsTableSeeder::class,
        ]);

        if (EmailTemplate::where('type', 'New Order Admin')->count() == 0) {
            $emailTemplete = new EmailTemplate();
            $emailTemplete->type = 'New Order Admin';
            $emailTemplete->subject = 'New Order';
            $emailTemplete->body = '<p>You Got a order, Transaction number {transaction_number}</p>';
            $emailTemplete->save();
        }

        // VAT (UAE)
        if (\App\Models\Tax::where('name', 'VAT (UAE)')->count() == 0) {
            \App\Models\Tax::create([
                'name' => 'VAT (UAE)',
                'value' => 5,
                'status' => 1
            ]);
        }

        // Local Shipping
        if (\App\Models\ShippingService::where('title', 'Local Shipping')->count() == 0) {
            \App\Models\ShippingService::create([
                'title' => 'Local Shipping',
                'price' => 20, 
                'status' => 1,
                'is_condition' => 0,
                'minimum_price' => 0
            ]);
        }

        // Arabic Language
        if (\App\Models\Language::where('language', 'Arabic')->count() == 0) {
            \App\Models\Language::create([
                'name' => 'Arabic',
                'language' => 'Arabic',
                'file' => 'ar.json',
                'rtl' => 1,
                'is_default' => 0,
                'type' => 'Website'
            ]);
        }
    }
}
