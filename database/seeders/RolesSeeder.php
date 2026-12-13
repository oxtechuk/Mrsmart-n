<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * php artisan db:seed --class=RolesSeeder
     */
    public function run()
    {
        $roles = [

            // 1 - Customer Support
            // Can manage user roles, website settings, view/reply to tickets
            // NO: pricing, product mgmt, financial reports, customer data export
            [
                'name'    => 'Customer Support',
                'section' => json_encode([
                    'Manage System User',
                    'Manage Site',
                    'Manages Tickets',
                    'View Orders',
                ]),
            ],

            // 2 - Marketing (Optional)
            // Can view products, promotions, basic sales
            // NO: edit prices, customer personal data, orders, payments, system settings
            [
                'name'    => 'Marketing',
                'section' => json_encode([
                    'View Products',
                    'View Promotions',
                    'View Basic Sales',
                ]),
            ],

            // 3 - Warehouse / Operations (Optional)
            // Can view orders, update status, manage stock
            // NO: prices, profits, customer messages, financial data, products, users, site settings
            [
                'name'    => 'Warehouse / Operations',
                'section' => json_encode([
                    'View Orders',
                    'Update Order Status',
                    'Manage Stock',
                ]),
            ],

            // 4 - Support (Customer Service)
            // Can view/reply to tickets, track orders
            // NO: prices, financial reports, products, users, site settings
            [
                'name'    => 'Support (Customer Service)',
                'section' => json_encode([
                    'Manages Tickets',
                    'View Orders',
                ]),
            ],

            // 5 - Accountant (Financial Access Only)
            // Can manage all financial data: prices, discounts, VAT, payments, invoices, reports
            // NO: add/delete/edit products, customer data, inquiries, analytics, system settings, users
            [
                'name'    => 'Accountant',
                'section' => json_encode([
                    'Transactions',
                    'View Financial Reports',
                    'Manage Prices',
                    'Manage Payments',
                ]),
            ],
        ];

        foreach ($roles as $role) {
            // Avoid duplicates — only create if name doesn't already exist
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['section' => $role['section']]
            );
        }

        $this->command->info('✅ Roles seeded successfully (5 roles).');
    }
}
