<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PromotionManagerRecord;
use App\Models\PromotionManagerParty;
use App\Models\PromotionManagerCash;
use App\Models\PromotionManagerCrew;
use App\Models\PromotionManagerSupply;
use App\Models\PromotionManagerDiary;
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
                'name' => 'Primelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000017',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@promotion-manager.test'],
            [
                'name' => 'Elena Vogel Primelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000000171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@promotion-manager.test'],
            [
                'name' => 'Jonas Novak Primelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000000172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primelane',
            'legal_name' => 'Primelane Promotion Manager',
            'tagline' => 'Promotion Manager in Madrid',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '117 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000017',
            'company_email' => 'hello@promotion-manager.test',
            'whatsapp' => '3400000017',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'PRIM-0017',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PromotionManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Promotion Manager record 1 · Elena Vogel · Primelane'],
            [
                'counter_name' => 'Promotion Manager record 1 · Elena Vogel · Primelane',
                'sku_code' => 'Madrid SKU 1',
                'aisle_code' => 'Madrid Aisle 1',
                'on_hand' => 19,
                'condition_note' => 'Promotion Manager record 1 · Elena Vogel · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 363.00 EUR. It belongs on the Promotion Manager book and is not reused by another application.',
                'sequence_no' => 19
            ]
        );
        PromotionManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Promotion Manager record 2 · Jonas Novak · Primelane'],
            [
                'counter_name' => 'Promotion Manager record 2 · Jonas Novak · Primelane',
                'sku_code' => 'Madrid SKU 2',
                'aisle_code' => 'Madrid Aisle 2',
                'on_hand' => 24,
                'condition_note' => 'Promotion Manager record 2 · Jonas Novak · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 387.00 EUR. It belongs on the Promotion Manager book and is not reused by another application.',
                'sequence_no' => 24
            ]
        );
        PromotionManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Promotion Manager record 3 · Ines Vogel · Primelane'],
            [
                'counter_name' => 'Promotion Manager record 3 · Ines Vogel · Primelane',
                'sku_code' => 'Madrid SKU 3',
                'aisle_code' => 'Madrid Aisle 3',
                'on_hand' => 29,
                'condition_note' => 'Promotion Manager record 3 · Ines Vogel · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 411.00 EUR. It belongs on the Promotion Manager book and is not reused by another application.',
                'sequence_no' => 29
            ]
        );
        PromotionManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Promotion Manager record 4 · Hugo Novak · Primelane'],
            [
                'counter_name' => 'Promotion Manager record 4 · Hugo Novak · Primelane',
                'sku_code' => 'Madrid SKU 4',
                'aisle_code' => 'Madrid Aisle 4',
                'on_hand' => 34,
                'condition_note' => 'Promotion Manager record 4 · Hugo Novak · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 435.00 EUR. It belongs on the Promotion Manager book and is not reused by another application.',
                'sequence_no' => 34
            ]
        );
        PromotionManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Promotion Manager party 1 · Greta Vogel · Primelane'],
            [
                'shopper_name' => 'Promotion Manager party 1 · Greta Vogel · Primelane',
                'loyalty_code' => 'Madrid Loyalty code 1',
                'visit_count' => 19,
                'lifetime_spend' => 374.00,
                'channel_name' => 'Greta Vogel',
                'source_name' => 'Greta Vogel'
            ]
        );
        PromotionManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Promotion Manager party 2 · Luca Novak · Primelane'],
            [
                'shopper_name' => 'Promotion Manager party 2 · Luca Novak · Primelane',
                'loyalty_code' => 'Madrid Loyalty code 2',
                'visit_count' => 24,
                'lifetime_spend' => 398.00,
                'channel_name' => 'Luca Novak',
                'source_name' => 'Luca Novak'
            ]
        );
        PromotionManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Promotion Manager party 3 · Freya Vogel · Primelane'],
            [
                'shopper_name' => 'Promotion Manager party 3 · Freya Vogel · Primelane',
                'loyalty_code' => 'Madrid Loyalty code 3',
                'visit_count' => 29,
                'lifetime_spend' => 422.00,
                'channel_name' => 'Freya Vogel',
                'source_name' => 'Freya Vogel'
            ]
        );
        PromotionManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Promotion Manager party 4 · Mateo Novak · Primelane'],
            [
                'shopper_name' => 'Promotion Manager party 4 · Mateo Novak · Primelane',
                'loyalty_code' => 'Madrid Loyalty code 4',
                'visit_count' => 34,
                'lifetime_spend' => 446.00,
                'channel_name' => 'Mateo Novak',
                'source_name' => 'Mateo Novak'
            ]
        );
        PromotionManagerCash::query()->updateOrCreate(
            ['money_title' => 'Promotion Manager cash 1 · Clara Vogel · Primelane'],
            [
                'money_title' => 'Promotion Manager cash 1 · Clara Vogel · Primelane',
                'payer_name' => 'Clara Vogel',
                'net_amount' => 385.00,
                'tax_amount' => 385.00,
                'reference_code' => 'Madrid Reference 1',
                'approved_flag' => true
            ]
        );
        PromotionManagerCash::query()->updateOrCreate(
            ['money_title' => 'Promotion Manager cash 2 · Soren Novak · Primelane'],
            [
                'money_title' => 'Promotion Manager cash 2 · Soren Novak · Primelane',
                'payer_name' => 'Soren Novak',
                'net_amount' => 409.00,
                'tax_amount' => 409.00,
                'reference_code' => 'Madrid Reference 2',
                'approved_flag' => false
            ]
        );
        PromotionManagerCash::query()->updateOrCreate(
            ['money_title' => 'Promotion Manager cash 3 · Petra Vogel · Primelane'],
            [
                'money_title' => 'Promotion Manager cash 3 · Petra Vogel · Primelane',
                'payer_name' => 'Petra Vogel',
                'net_amount' => 433.00,
                'tax_amount' => 433.00,
                'reference_code' => 'Madrid Reference 3',
                'approved_flag' => true
            ]
        );
        PromotionManagerCash::query()->updateOrCreate(
            ['money_title' => 'Promotion Manager cash 4 · Nolan Novak · Primelane'],
            [
                'money_title' => 'Promotion Manager cash 4 · Nolan Novak · Primelane',
                'payer_name' => 'Nolan Novak',
                'net_amount' => 457.00,
                'tax_amount' => 457.00,
                'reference_code' => 'Madrid Reference 4',
                'approved_flag' => false
            ]
        );
        PromotionManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Promotion Manager crew 1 · Elena Vogel Primelane · Primelane'],
            [
                'crew_name' => 'Promotion Manager crew 1 · Elena Vogel Primelane · Primelane',
                'role_title' => 'Madrid Role title 1',
                'phone_no' => 'Madrid Phone 1',
                'overtime_ok' => true,
                'crew_note' => 'Promotion Manager crew 1 · Elena Vogel Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 396.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Elena Vogel Primelane'
            ]
        );
        PromotionManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Promotion Manager crew 2 · Jonas Novak Primelane · Primelane'],
            [
                'crew_name' => 'Promotion Manager crew 2 · Jonas Novak Primelane · Primelane',
                'role_title' => 'Madrid Role title 2',
                'phone_no' => 'Madrid Phone 2',
                'overtime_ok' => false,
                'crew_note' => 'Promotion Manager crew 2 · Jonas Novak Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 420.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Jonas Novak Primelane'
            ]
        );
        PromotionManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Promotion Manager crew 3 · Ines Vogel Primelane · Primelane'],
            [
                'crew_name' => 'Promotion Manager crew 3 · Ines Vogel Primelane · Primelane',
                'role_title' => 'Madrid Role title 3',
                'phone_no' => 'Madrid Phone 3',
                'overtime_ok' => true,
                'crew_note' => 'Promotion Manager crew 3 · Ines Vogel Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 444.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Ines Vogel Primelane'
            ]
        );
        PromotionManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Promotion Manager crew 4 · Hugo Novak Primelane · Primelane'],
            [
                'crew_name' => 'Promotion Manager crew 4 · Hugo Novak Primelane · Primelane',
                'role_title' => 'Madrid Role title 4',
                'phone_no' => 'Madrid Phone 4',
                'overtime_ok' => false,
                'crew_note' => 'Promotion Manager crew 4 · Hugo Novak Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 468.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.',
                'language_name' => 'Hugo Novak Primelane'
            ]
        );
        PromotionManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Promotion Manager supply 1 · Greta Vogel Primelane · Primelane'],
            [
                'supplier_name' => 'Promotion Manager supply 1 · Greta Vogel Primelane · Primelane',
                'item_name' => 'Greta Vogel Primelane',
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'contact_name' => 'Greta Vogel Primelane',
                'tax_number' => 'Madrid Tax number 1'
            ]
        );
        PromotionManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Promotion Manager supply 2 · Luca Novak Primelane · Primelane'],
            [
                'supplier_name' => 'Promotion Manager supply 2 · Luca Novak Primelane · Primelane',
                'item_name' => 'Luca Novak Primelane',
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'contact_name' => 'Luca Novak Primelane',
                'tax_number' => 'Madrid Tax number 2'
            ]
        );
        PromotionManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Promotion Manager supply 3 · Freya Vogel Primelane · Primelane'],
            [
                'supplier_name' => 'Promotion Manager supply 3 · Freya Vogel Primelane · Primelane',
                'item_name' => 'Freya Vogel Primelane',
                'next_delivery' => '2026-12-20',
                'preferred' => true,
                'contact_name' => 'Freya Vogel Primelane',
                'tax_number' => 'Madrid Tax number 3'
            ]
        );
        PromotionManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Promotion Manager supply 4 · Mateo Novak Primelane · Primelane'],
            [
                'supplier_name' => 'Promotion Manager supply 4 · Mateo Novak Primelane · Primelane',
                'item_name' => 'Mateo Novak Primelane',
                'next_delivery' => '2026-12-21',
                'preferred' => false,
                'contact_name' => 'Mateo Novak Primelane',
                'tax_number' => 'Madrid Tax number 4'
            ]
        );
        PromotionManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Promotion Manager diary 1 · Clara Vogel Primelane · Primelane'],
            [
                'entry_title' => 'Promotion Manager diary 1 · Clara Vogel Primelane · Primelane',
                'happened_on' => '2026-12-18',
                'entry_body' => 'Promotion Manager diary 1 · Clara Vogel Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 418.00 EUR. It belongs on the Diary · Primelane book and is not reused by another application.',
                'cost_impact' => 418.00,
                'public_flag' => true,
                'next_step' => 'Madrid Next step 1'
            ]
        );
        PromotionManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Promotion Manager diary 2 · Soren Novak Primelane · Primelane'],
            [
                'entry_title' => 'Promotion Manager diary 2 · Soren Novak Primelane · Primelane',
                'happened_on' => '2026-12-19',
                'entry_body' => 'Promotion Manager diary 2 · Soren Novak Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 442.00 EUR. It belongs on the Diary · Primelane book and is not reused by another application.',
                'cost_impact' => 442.00,
                'public_flag' => false,
                'next_step' => 'Madrid Next step 2'
            ]
        );
        PromotionManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Promotion Manager diary 3 · Petra Vogel Primelane · Primelane'],
            [
                'entry_title' => 'Promotion Manager diary 3 · Petra Vogel Primelane · Primelane',
                'happened_on' => '2026-12-20',
                'entry_body' => 'Promotion Manager diary 3 · Petra Vogel Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 466.00 EUR. It belongs on the Diary · Primelane book and is not reused by another application.',
                'cost_impact' => 466.00,
                'public_flag' => true,
                'next_step' => 'Madrid Next step 3'
            ]
        );
        PromotionManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Promotion Manager diary 4 · Nolan Novak Primelane · Primelane'],
            [
                'entry_title' => 'Promotion Manager diary 4 · Nolan Novak Primelane · Primelane',
                'happened_on' => '2026-12-21',
                'entry_body' => 'Promotion Manager diary 4 · Nolan Novak Primelane · Primelane is a retail row for Primelane in Madrid, Spain. The amount on this row is 490.00 EUR. It belongs on the Diary · Primelane book and is not reused by another application.',
                'cost_impact' => 490.00,
                'public_flag' => false,
                'next_step' => 'Madrid Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'promotion-manager-open'],
            [
                'title' => 'How Primelane opens Promotion Manager',
                'excerpt' => 'Promotion Manager is the operating desk Primelane uses in Madrid for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Primelane in Madrid runs Promotion Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'promotion-manager-monday'],
            [
                'title' => 'Promotion Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Promotion Manager, then Money · Primelane, then Diary · Primelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
