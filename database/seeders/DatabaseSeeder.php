<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleFormBuilderRecord;
use App\Models\WholesaleFormBuilderParty;
use App\Models\WholesaleFormBuilderCash;
use App\Models\WholesaleFormBuilderCrew;
use App\Models\WholesaleFormBuilderSupply;
use App\Models\WholesaleFormBuilderDiary;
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
                'name' => 'Atlasdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000805',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-form-builder.test'],
            [
                'name' => 'Elena Silva Atlasdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000008051',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-form-builder.test'],
            [
                'name' => 'Jonas Horvat Atlasdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000008052',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlasdock',
            'legal_name' => 'Atlasdock Wholesale Form Builder',
            'tagline' => 'Wholesale Form Builder in Warsaw',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '905 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000805',
            'company_email' => 'hello@wholesale-form-builder.test',
            'whatsapp' => '4800000805',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'ATLA-0805',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleFormBuilderRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Form Builder record 1 · Elena Silva Atlasdock · Atlasdock'],
            [
                'order_no' => 'Wholesale Form Builder record 1 · Elena Silva Atlasdock · Atlasdock',
                'account_name' => 'Elena Silva Atlasdock',
                'channel_name' => 'Elena Silva Atlasdock',
                'quantity_count' => 87,
                'money_amount' => 935.00,
                'approved_flag' => true
            ]
        );
        WholesaleFormBuilderRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Form Builder record 2 · Jonas Horvat Atlasdock · Atlasdock'],
            [
                'order_no' => 'Wholesale Form Builder record 2 · Jonas Horvat Atlasdock · Atlasdock',
                'account_name' => 'Jonas Horvat Atlasdock',
                'channel_name' => 'Jonas Horvat Atlasdock',
                'quantity_count' => 2,
                'money_amount' => 959.00,
                'approved_flag' => false
            ]
        );
        WholesaleFormBuilderRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Form Builder record 3 · Ines Silva Atlasdock · Atlasdock'],
            [
                'order_no' => 'Wholesale Form Builder record 3 · Ines Silva Atlasdock · Atlasdock',
                'account_name' => 'Ines Silva Atlasdock',
                'channel_name' => 'Ines Silva Atlasdock',
                'quantity_count' => 7,
                'money_amount' => 983.00,
                'approved_flag' => true
            ]
        );
        WholesaleFormBuilderRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Form Builder record 4 · Hugo Horvat Atlasdock · Atlasdock'],
            [
                'order_no' => 'Wholesale Form Builder record 4 · Hugo Horvat Atlasdock · Atlasdock',
                'account_name' => 'Hugo Horvat Atlasdock',
                'channel_name' => 'Hugo Horvat Atlasdock',
                'quantity_count' => 12,
                'money_amount' => 1007.00,
                'approved_flag' => false
            ]
        );
        WholesaleFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Form Builder party 1 · Greta Silva Atlasdock · Atlasdock'],
            [
                'account_name' => 'Wholesale Form Builder party 1 · Greta Silva Atlasdock · Atlasdock',
                'contact_name' => 'Greta Silva Atlasdock',
                'channel_name' => 'Greta Silva Atlasdock',
                'handler_name' => 'Greta Silva Atlasdock',
                'window_end' => '2026-12-23 08:15:00',
                'source_name' => 'Greta Silva Atlasdock'
            ]
        );
        WholesaleFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Form Builder party 2 · Luca Horvat Atlasdock · Atlasdock'],
            [
                'account_name' => 'Wholesale Form Builder party 2 · Luca Horvat Atlasdock · Atlasdock',
                'contact_name' => 'Luca Horvat Atlasdock',
                'channel_name' => 'Luca Horvat Atlasdock',
                'handler_name' => 'Luca Horvat Atlasdock',
                'window_end' => '2026-12-24 09:15:00',
                'source_name' => 'Luca Horvat Atlasdock'
            ]
        );
        WholesaleFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Form Builder party 3 · Freya Silva Atlasdock · Atlasdock'],
            [
                'account_name' => 'Wholesale Form Builder party 3 · Freya Silva Atlasdock · Atlasdock',
                'contact_name' => 'Freya Silva Atlasdock',
                'channel_name' => 'Freya Silva Atlasdock',
                'handler_name' => 'Freya Silva Atlasdock',
                'window_end' => '2026-12-25 10:15:00',
                'source_name' => 'Freya Silva Atlasdock'
            ]
        );
        WholesaleFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Form Builder party 4 · Mateo Horvat Atlasdock · Atlasdock'],
            [
                'account_name' => 'Wholesale Form Builder party 4 · Mateo Horvat Atlasdock · Atlasdock',
                'contact_name' => 'Mateo Horvat Atlasdock',
                'channel_name' => 'Mateo Horvat Atlasdock',
                'handler_name' => 'Mateo Horvat Atlasdock',
                'window_end' => '2026-12-26 11:15:00',
                'source_name' => 'Mateo Horvat Atlasdock'
            ]
        );
        WholesaleFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Form Builder cash 1 · Clara Silva Atlasdock · Atlasdock'],
            [
                'currency_code' => 'Wholesale Form Builder cash 1 · Clara Silva Atlasdock · Atlasdock',
                'late_fee' => 957.00,
                'issued_on' => '2026-12-23',
                'tax_amount' => 957.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        WholesaleFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Form Builder cash 2 · Soren Horvat Atlasdock · Atlasdock'],
            [
                'currency_code' => 'Wholesale Form Builder cash 2 · Soren Horvat Atlasdock · Atlasdock',
                'late_fee' => 981.00,
                'issued_on' => '2026-12-24',
                'tax_amount' => 981.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        WholesaleFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Form Builder cash 3 · Petra Silva Atlasdock · Atlasdock'],
            [
                'currency_code' => 'Wholesale Form Builder cash 3 · Petra Silva Atlasdock · Atlasdock',
                'late_fee' => 1005.00,
                'issued_on' => '2026-12-25',
                'tax_amount' => 1005.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        WholesaleFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Form Builder cash 4 · Nolan Horvat Atlasdock · Atlasdock'],
            [
                'currency_code' => 'Wholesale Form Builder cash 4 · Nolan Horvat Atlasdock · Atlasdock',
                'late_fee' => 1029.00,
                'issued_on' => '2026-12-26',
                'tax_amount' => 1029.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        WholesaleFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Form Builder crew 1 · Elena Silva Atlasdock · Atlasdock'],
            [
                'station_name' => 'Wholesale Form Builder crew 1 · Elena Silva Atlasdock · Atlasdock',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Silva Atlasdock',
                'shift_name' => 'open',
                'hours_week' => 87,
                'active_crew' => true
            ]
        );
        WholesaleFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Form Builder crew 2 · Jonas Horvat Atlasdock · Atlasdock'],
            [
                'station_name' => 'Wholesale Form Builder crew 2 · Jonas Horvat Atlasdock · Atlasdock',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Horvat Atlasdock',
                'shift_name' => 'mid',
                'hours_week' => 2,
                'active_crew' => false
            ]
        );
        WholesaleFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Form Builder crew 3 · Ines Silva Atlasdock · Atlasdock'],
            [
                'station_name' => 'Wholesale Form Builder crew 3 · Ines Silva Atlasdock · Atlasdock',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Silva Atlasdock',
                'shift_name' => 'close',
                'hours_week' => 7,
                'active_crew' => true
            ]
        );
        WholesaleFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Form Builder crew 4 · Hugo Horvat Atlasdock · Atlasdock'],
            [
                'station_name' => 'Wholesale Form Builder crew 4 · Hugo Horvat Atlasdock · Atlasdock',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Horvat Atlasdock',
                'shift_name' => 'night',
                'hours_week' => 12,
                'active_crew' => false
            ]
        );
        WholesaleFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Form Builder supply 1 · Greta Silva Atlasdock · Atlasdock'],
            [
                'sku_code' => 'Wholesale Form Builder supply 1 · Greta Silva Atlasdock · Atlasdock',
                'preferred' => true,
                'contact_name' => 'Greta Silva Atlasdock',
                'contract_until' => '2026-12-23',
                'quality_ok' => true,
                'currency_code' => 'Warsaw Currency 1'
            ]
        );
        WholesaleFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Form Builder supply 2 · Luca Horvat Atlasdock · Atlasdock'],
            [
                'sku_code' => 'Wholesale Form Builder supply 2 · Luca Horvat Atlasdock · Atlasdock',
                'preferred' => false,
                'contact_name' => 'Luca Horvat Atlasdock',
                'contract_until' => '2026-12-24',
                'quality_ok' => false,
                'currency_code' => 'Warsaw Currency 2'
            ]
        );
        WholesaleFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Form Builder supply 3 · Freya Silva Atlasdock · Atlasdock'],
            [
                'sku_code' => 'Wholesale Form Builder supply 3 · Freya Silva Atlasdock · Atlasdock',
                'preferred' => true,
                'contact_name' => 'Freya Silva Atlasdock',
                'contract_until' => '2026-12-25',
                'quality_ok' => true,
                'currency_code' => 'Warsaw Currency 3'
            ]
        );
        WholesaleFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Form Builder supply 4 · Mateo Horvat Atlasdock · Atlasdock'],
            [
                'sku_code' => 'Wholesale Form Builder supply 4 · Mateo Horvat Atlasdock · Atlasdock',
                'preferred' => false,
                'contact_name' => 'Mateo Horvat Atlasdock',
                'contract_until' => '2026-12-26',
                'quality_ok' => false,
                'currency_code' => 'Warsaw Currency 4'
            ]
        );
        WholesaleFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Form Builder diary 1 · Clara Silva Atlasdock · Atlasdock'],
            [
                'owner_name' => 'Wholesale Form Builder diary 1 · Clara Silva Atlasdock · Atlasdock',
                'location_name' => 'Clara Silva Atlasdock',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => true,
                'attachment_ref' => 'Warsaw File reference 1',
                'public_flag' => true
            ]
        );
        WholesaleFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Form Builder diary 2 · Soren Horvat Atlasdock · Atlasdock'],
            [
                'owner_name' => 'Wholesale Form Builder diary 2 · Soren Horvat Atlasdock · Atlasdock',
                'location_name' => 'Soren Horvat Atlasdock',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => false,
                'attachment_ref' => 'Warsaw File reference 2',
                'public_flag' => false
            ]
        );
        WholesaleFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Form Builder diary 3 · Petra Silva Atlasdock · Atlasdock'],
            [
                'owner_name' => 'Wholesale Form Builder diary 3 · Petra Silva Atlasdock · Atlasdock',
                'location_name' => 'Petra Silva Atlasdock',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => true,
                'attachment_ref' => 'Warsaw File reference 3',
                'public_flag' => true
            ]
        );
        WholesaleFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Form Builder diary 4 · Nolan Horvat Atlasdock · Atlasdock'],
            [
                'owner_name' => 'Wholesale Form Builder diary 4 · Nolan Horvat Atlasdock · Atlasdock',
                'location_name' => 'Nolan Horvat Atlasdock',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => false,
                'attachment_ref' => 'Warsaw File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-form-builder-open'],
            [
                'title' => 'How Atlasdock opens Wholesale Form Builder',
                'excerpt' => 'Open Atlasdock when the warehouse in Warsaw needs Wholesale Form Builder handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Atlasdock in Warsaw runs Wholesale Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-form-builder-monday'],
            [
                'title' => 'Wholesale Form Builder Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Form Builder, then Money · Atlasdock, then Diary · Atlasdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
