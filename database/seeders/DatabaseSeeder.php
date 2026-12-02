<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantOrderManagerRecord;
use App\Models\RestaurantOrderManagerParty;
use App\Models\RestaurantOrderManagerCash;
use App\Models\RestaurantOrderManagerCrew;
use App\Models\RestaurantOrderManagerSupply;
use App\Models\RestaurantOrderManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Elmworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000081',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-order-manager.test'],
            [
                'name' => 'Hana Sato Elmworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000000811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-order-manager.test'],
            [
                'name' => 'Kenji Suzuki Elmworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000000812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmworks',
            'legal_name' => 'Elmworks Restaurant Order Manager',
            'tagline' => 'Restaurant Order Manager in Osaka',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '181 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000081',
            'company_email' => 'hello@restaurant-order-manager.test',
            'whatsapp' => '8100000081',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'ELMW-0081',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantOrderManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Order Manager record 1 · Hana Sato Elmworks · Elmworks'],
            [
                'ticket_no' => 'Restaurant Order Manager record 1 · Hana Sato Elmworks · Elmworks',
                'table_code' => 'Osaka Table 1',
                'cover_count' => 83,
                'owner_name' => 'Hana Sato Elmworks',
                'due_on' => '2026-12-01',
                'condition_note' => 'Restaurant Order Manager record 1 · Hana Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1579.00 JPY. It belongs on the Restaurant Order Manager book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Order Manager record 2 · Kenji Suzuki Elmworks · Elmworks'],
            [
                'ticket_no' => 'Restaurant Order Manager record 2 · Kenji Suzuki Elmworks · Elmworks',
                'table_code' => 'Osaka Table 2',
                'cover_count' => 88,
                'owner_name' => 'Kenji Suzuki Elmworks',
                'due_on' => '2026-12-02',
                'condition_note' => 'Restaurant Order Manager record 2 · Kenji Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1603.00 JPY. It belongs on the Restaurant Order Manager book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Order Manager record 3 · Mei Sato Elmworks · Elmworks'],
            [
                'ticket_no' => 'Restaurant Order Manager record 3 · Mei Sato Elmworks · Elmworks',
                'table_code' => 'Osaka Table 3',
                'cover_count' => 3,
                'owner_name' => 'Mei Sato Elmworks',
                'due_on' => '2026-12-03',
                'condition_note' => 'Restaurant Order Manager record 3 · Mei Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1627.00 JPY. It belongs on the Restaurant Order Manager book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Order Manager record 4 · Sora Suzuki Elmworks · Elmworks'],
            [
                'ticket_no' => 'Restaurant Order Manager record 4 · Sora Suzuki Elmworks · Elmworks',
                'table_code' => 'Osaka Table 4',
                'cover_count' => 8,
                'owner_name' => 'Sora Suzuki Elmworks',
                'due_on' => '2026-12-04',
                'condition_note' => 'Restaurant Order Manager record 4 · Sora Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1651.00 JPY. It belongs on the Restaurant Order Manager book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Order Manager party 1 · Minh Sato Elmworks · Elmworks'],
            [
                'guest_name' => 'Restaurant Order Manager party 1 · Minh Sato Elmworks · Elmworks',
                'favourite_dish' => 'Osaka Favourite dish 1',
                'cover_count' => 83,
                'house_account' => true,
                'phone_no' => 'Osaka Phone 1',
                'handler_name' => 'Minh Sato Elmworks'
            ]
        );
        RestaurantOrderManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Order Manager party 2 · Aya Suzuki Elmworks · Elmworks'],
            [
                'guest_name' => 'Restaurant Order Manager party 2 · Aya Suzuki Elmworks · Elmworks',
                'favourite_dish' => 'Osaka Favourite dish 2',
                'cover_count' => 88,
                'house_account' => false,
                'phone_no' => 'Osaka Phone 2',
                'handler_name' => 'Aya Suzuki Elmworks'
            ]
        );
        RestaurantOrderManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Order Manager party 3 · Wei Sato Elmworks · Elmworks'],
            [
                'guest_name' => 'Restaurant Order Manager party 3 · Wei Sato Elmworks · Elmworks',
                'favourite_dish' => 'Osaka Favourite dish 3',
                'cover_count' => 3,
                'house_account' => true,
                'phone_no' => 'Osaka Phone 3',
                'handler_name' => 'Wei Sato Elmworks'
            ]
        );
        RestaurantOrderManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Order Manager party 4 · Haruto Suzuki Elmworks · Elmworks'],
            [
                'guest_name' => 'Restaurant Order Manager party 4 · Haruto Suzuki Elmworks · Elmworks',
                'favourite_dish' => 'Osaka Favourite dish 4',
                'cover_count' => 8,
                'house_account' => false,
                'phone_no' => 'Osaka Phone 4',
                'handler_name' => 'Haruto Suzuki Elmworks'
            ]
        );
        RestaurantOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Order Manager cash 1 · Linh Sato Elmworks · Elmworks'],
            [
                'money_title' => 'Restaurant Order Manager cash 1 · Linh Sato Elmworks · Elmworks',
                'issued_on' => '2026-12-01',
                'method_name' => 'cash',
                'reference_code' => 'Osaka Reference 1',
                'currency_code' => 'Osaka Currency 1',
                'money_note' => 'Restaurant Order Manager cash 1 · Linh Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1601.00 JPY. It belongs on the Money · Elmworks book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Order Manager cash 2 · Jiwoo Suzuki Elmworks · Elmworks'],
            [
                'money_title' => 'Restaurant Order Manager cash 2 · Jiwoo Suzuki Elmworks · Elmworks',
                'issued_on' => '2026-12-02',
                'method_name' => 'card',
                'reference_code' => 'Osaka Reference 2',
                'currency_code' => 'Osaka Currency 2',
                'money_note' => 'Restaurant Order Manager cash 2 · Jiwoo Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1625.00 JPY. It belongs on the Money · Elmworks book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Order Manager cash 3 · An Sato Elmworks · Elmworks'],
            [
                'money_title' => 'Restaurant Order Manager cash 3 · An Sato Elmworks · Elmworks',
                'issued_on' => '2026-12-03',
                'method_name' => 'transfer',
                'reference_code' => 'Osaka Reference 3',
                'currency_code' => 'Osaka Currency 3',
                'money_note' => 'Restaurant Order Manager cash 3 · An Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1649.00 JPY. It belongs on the Money · Elmworks book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Order Manager cash 4 · Riku Suzuki Elmworks · Elmworks'],
            [
                'money_title' => 'Restaurant Order Manager cash 4 · Riku Suzuki Elmworks · Elmworks',
                'issued_on' => '2026-12-04',
                'method_name' => 'credit',
                'reference_code' => 'Osaka Reference 4',
                'currency_code' => 'Osaka Currency 4',
                'money_note' => 'Restaurant Order Manager cash 4 · Riku Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1673.00 JPY. It belongs on the Money · Elmworks book and is not reused by another application.'
            ]
        );
        RestaurantOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Order Manager crew 1 · Hana Sato Elmworks · Elmworks'],
            [
                'crew_name' => 'Restaurant Order Manager crew 1 · Hana Sato Elmworks · Elmworks',
                'hourly_rate' => 1612.00,
                'phone_no' => 'Osaka Phone 1',
                'hired_on' => '2026-12-01',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Sato Elmworks'
            ]
        );
        RestaurantOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Order Manager crew 2 · Kenji Suzuki Elmworks · Elmworks'],
            [
                'crew_name' => 'Restaurant Order Manager crew 2 · Kenji Suzuki Elmworks · Elmworks',
                'hourly_rate' => 1636.00,
                'phone_no' => 'Osaka Phone 2',
                'hired_on' => '2026-12-02',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Suzuki Elmworks'
            ]
        );
        RestaurantOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Order Manager crew 3 · Mei Sato Elmworks · Elmworks'],
            [
                'crew_name' => 'Restaurant Order Manager crew 3 · Mei Sato Elmworks · Elmworks',
                'hourly_rate' => 1660.00,
                'phone_no' => 'Osaka Phone 3',
                'hired_on' => '2026-12-03',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Sato Elmworks'
            ]
        );
        RestaurantOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Order Manager crew 4 · Sora Suzuki Elmworks · Elmworks'],
            [
                'crew_name' => 'Restaurant Order Manager crew 4 · Sora Suzuki Elmworks · Elmworks',
                'hourly_rate' => 1684.00,
                'phone_no' => 'Osaka Phone 4',
                'hired_on' => '2026-12-04',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Suzuki Elmworks'
            ]
        );
        RestaurantOrderManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Order Manager supply 1 · Minh Sato Elmworks · Elmworks'],
            [
                'supplier_name' => 'Restaurant Order Manager supply 1 · Minh Sato Elmworks · Elmworks',
                'pack_qty' => 83,
                'lead_days' => 83,
                'next_delivery' => '2026-12-01',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        RestaurantOrderManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Order Manager supply 2 · Aya Suzuki Elmworks · Elmworks'],
            [
                'supplier_name' => 'Restaurant Order Manager supply 2 · Aya Suzuki Elmworks · Elmworks',
                'pack_qty' => 88,
                'lead_days' => 88,
                'next_delivery' => '2026-12-02',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        RestaurantOrderManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Order Manager supply 3 · Wei Sato Elmworks · Elmworks'],
            [
                'supplier_name' => 'Restaurant Order Manager supply 3 · Wei Sato Elmworks · Elmworks',
                'pack_qty' => 3,
                'lead_days' => 3,
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        RestaurantOrderManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Order Manager supply 4 · Haruto Suzuki Elmworks · Elmworks'],
            [
                'supplier_name' => 'Restaurant Order Manager supply 4 · Haruto Suzuki Elmworks · Elmworks',
                'pack_qty' => 8,
                'lead_days' => 8,
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        RestaurantOrderManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Order Manager diary 1 · Linh Sato Elmworks · Elmworks'],
            [
                'entry_title' => 'Restaurant Order Manager diary 1 · Linh Sato Elmworks · Elmworks',
                'owner_name' => 'Linh Sato Elmworks',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Order Manager diary 1 · Linh Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1634.00 JPY. It belongs on the Diary · Elmworks book and is not reused by another application.',
                'attachment_ref' => 'Osaka File reference 1',
                'cost_impact' => 1634.00
            ]
        );
        RestaurantOrderManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Order Manager diary 2 · Jiwoo Suzuki Elmworks · Elmworks'],
            [
                'entry_title' => 'Restaurant Order Manager diary 2 · Jiwoo Suzuki Elmworks · Elmworks',
                'owner_name' => 'Jiwoo Suzuki Elmworks',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Order Manager diary 2 · Jiwoo Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1658.00 JPY. It belongs on the Diary · Elmworks book and is not reused by another application.',
                'attachment_ref' => 'Osaka File reference 2',
                'cost_impact' => 1658.00
            ]
        );
        RestaurantOrderManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Order Manager diary 3 · An Sato Elmworks · Elmworks'],
            [
                'entry_title' => 'Restaurant Order Manager diary 3 · An Sato Elmworks · Elmworks',
                'owner_name' => 'An Sato Elmworks',
                'closed_flag' => true,
                'entry_body' => 'Restaurant Order Manager diary 3 · An Sato Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1682.00 JPY. It belongs on the Diary · Elmworks book and is not reused by another application.',
                'attachment_ref' => 'Osaka File reference 3',
                'cost_impact' => 1682.00
            ]
        );
        RestaurantOrderManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Order Manager diary 4 · Riku Suzuki Elmworks · Elmworks'],
            [
                'entry_title' => 'Restaurant Order Manager diary 4 · Riku Suzuki Elmworks · Elmworks',
                'owner_name' => 'Riku Suzuki Elmworks',
                'closed_flag' => false,
                'entry_body' => 'Restaurant Order Manager diary 4 · Riku Suzuki Elmworks · Elmworks is a restaurant row for Elmworks in Osaka, Japan. The amount on this row is 1706.00 JPY. It belongs on the Diary · Elmworks book and is not reused by another application.',
                'attachment_ref' => 'Osaka File reference 4',
                'cost_impact' => 1706.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-order-manager-open'],
            [
                'title' => 'How Elmworks opens Restaurant Order Manager',
                'excerpt' => 'Restaurant Order Manager is the operating desk Elmworks uses in Osaka for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Elmworks in Osaka runs Restaurant Order Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-order-manager-monday'],
            [
                'title' => 'Restaurant Order Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Order Manager, then Money · Elmworks, then Diary · Elmworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
