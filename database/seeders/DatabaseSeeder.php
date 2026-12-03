<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionControlPanelRecord;
use App\Models\ConstructionControlPanelParty;
use App\Models\ConstructionControlPanelCash;
use App\Models\ConstructionControlPanelCrew;
use App\Models\ConstructionControlPanelSupply;
use App\Models\ConstructionControlPanelDiary;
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
                'name' => 'Quietyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000265',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-control-panel.test'],
            [
                'name' => 'Hana Tan Quietyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000002651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-control-panel.test'],
            [
                'name' => 'Kenji Pham Quietyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000002652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietyard',
            'legal_name' => 'Quietyard Construction Control Panel',
            'tagline' => 'Construction Control Panel in Osaka',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '365 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000265',
            'company_email' => 'hello@construction-control-panel.test',
            'whatsapp' => '8100000265',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'QUIE-0265',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionControlPanelRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Control Panel record 1 · Hana Tan Quietyard · Quietyard'],
            [
                'job_code' => 'Construction Control Panel record 1 · Hana Tan Quietyard · Quietyard',
                'site_name' => 'Hana Tan Quietyard',
                'cost_to_date' => 275.00,
                'report_on' => '2026-12-23',
                'quantity_count' => 87,
                'sequence_no' => 87
            ]
        );
        ConstructionControlPanelRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Control Panel record 2 · Kenji Pham Quietyard · Quietyard'],
            [
                'job_code' => 'Construction Control Panel record 2 · Kenji Pham Quietyard · Quietyard',
                'site_name' => 'Kenji Pham Quietyard',
                'cost_to_date' => 299.00,
                'report_on' => '2026-12-24',
                'quantity_count' => 2,
                'sequence_no' => 2
            ]
        );
        ConstructionControlPanelRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Control Panel record 3 · Mei Tan Quietyard · Quietyard'],
            [
                'job_code' => 'Construction Control Panel record 3 · Mei Tan Quietyard · Quietyard',
                'site_name' => 'Mei Tan Quietyard',
                'cost_to_date' => 323.00,
                'report_on' => '2026-12-25',
                'quantity_count' => 7,
                'sequence_no' => 7
            ]
        );
        ConstructionControlPanelRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Control Panel record 4 · Sora Pham Quietyard · Quietyard'],
            [
                'job_code' => 'Construction Control Panel record 4 · Sora Pham Quietyard · Quietyard',
                'site_name' => 'Sora Pham Quietyard',
                'cost_to_date' => 347.00,
                'report_on' => '2026-12-26',
                'quantity_count' => 12,
                'sequence_no' => 12
            ]
        );
        ConstructionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Construction Control Panel party 1 · Minh Tan Quietyard · Quietyard'],
            [
                'account_name' => 'Construction Control Panel party 1 · Minh Tan Quietyard · Quietyard',
                'contact_name' => 'Minh Tan Quietyard',
                'open_balance' => 286.00,
                'credit_ok' => true,
                'opened_on' => '2026-12-23',
                'window_start' => '2026-12-23 08:15:00'
            ]
        );
        ConstructionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Construction Control Panel party 2 · Aya Pham Quietyard · Quietyard'],
            [
                'account_name' => 'Construction Control Panel party 2 · Aya Pham Quietyard · Quietyard',
                'contact_name' => 'Aya Pham Quietyard',
                'open_balance' => 310.00,
                'credit_ok' => false,
                'opened_on' => '2026-12-24',
                'window_start' => '2026-12-24 09:15:00'
            ]
        );
        ConstructionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Construction Control Panel party 3 · Wei Tan Quietyard · Quietyard'],
            [
                'account_name' => 'Construction Control Panel party 3 · Wei Tan Quietyard · Quietyard',
                'contact_name' => 'Wei Tan Quietyard',
                'open_balance' => 334.00,
                'credit_ok' => true,
                'opened_on' => '2026-12-25',
                'window_start' => '2026-12-25 10:15:00'
            ]
        );
        ConstructionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Construction Control Panel party 4 · Haruto Pham Quietyard · Quietyard'],
            [
                'account_name' => 'Construction Control Panel party 4 · Haruto Pham Quietyard · Quietyard',
                'contact_name' => 'Haruto Pham Quietyard',
                'open_balance' => 358.00,
                'credit_ok' => false,
                'opened_on' => '2026-12-26',
                'window_start' => '2026-12-26 11:15:00'
            ]
        );
        ConstructionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Control Panel cash 1 · Linh Tan Quietyard · Quietyard'],
            [
                'payer_name' => 'Construction Control Panel cash 1 · Linh Tan Quietyard · Quietyard',
                'tax_amount' => 297.00,
                'receipt_sent' => true,
                'currency_code' => 'Osaka Currency 1',
                'approved_flag' => true,
                'money_note' => 'Construction Control Panel cash 1 · Linh Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 297.00 JPY. It belongs on the Money · Quietyard book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Control Panel cash 2 · Jiwoo Pham Quietyard · Quietyard'],
            [
                'payer_name' => 'Construction Control Panel cash 2 · Jiwoo Pham Quietyard · Quietyard',
                'tax_amount' => 321.00,
                'receipt_sent' => false,
                'currency_code' => 'Osaka Currency 2',
                'approved_flag' => false,
                'money_note' => 'Construction Control Panel cash 2 · Jiwoo Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 321.00 JPY. It belongs on the Money · Quietyard book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Control Panel cash 3 · An Tan Quietyard · Quietyard'],
            [
                'payer_name' => 'Construction Control Panel cash 3 · An Tan Quietyard · Quietyard',
                'tax_amount' => 345.00,
                'receipt_sent' => true,
                'currency_code' => 'Osaka Currency 3',
                'approved_flag' => true,
                'money_note' => 'Construction Control Panel cash 3 · An Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 345.00 JPY. It belongs on the Money · Quietyard book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Control Panel cash 4 · Riku Pham Quietyard · Quietyard'],
            [
                'payer_name' => 'Construction Control Panel cash 4 · Riku Pham Quietyard · Quietyard',
                'tax_amount' => 369.00,
                'receipt_sent' => false,
                'currency_code' => 'Osaka Currency 4',
                'approved_flag' => false,
                'money_note' => 'Construction Control Panel cash 4 · Riku Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 369.00 JPY. It belongs on the Money · Quietyard book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Control Panel crew 1 · Hana Tan Quietyard · Quietyard'],
            [
                'role_title' => 'Construction Control Panel crew 1 · Hana Tan Quietyard · Quietyard',
                'active_crew' => true,
                'station_name' => 'Hana Tan Quietyard',
                'skill_name' => 'Hana Tan Quietyard',
                'review_on' => '2026-12-23',
                'crew_note' => 'Construction Control Panel crew 1 · Hana Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 308.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Control Panel crew 2 · Kenji Pham Quietyard · Quietyard'],
            [
                'role_title' => 'Construction Control Panel crew 2 · Kenji Pham Quietyard · Quietyard',
                'active_crew' => false,
                'station_name' => 'Kenji Pham Quietyard',
                'skill_name' => 'Kenji Pham Quietyard',
                'review_on' => '2026-12-24',
                'crew_note' => 'Construction Control Panel crew 2 · Kenji Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 332.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Control Panel crew 3 · Mei Tan Quietyard · Quietyard'],
            [
                'role_title' => 'Construction Control Panel crew 3 · Mei Tan Quietyard · Quietyard',
                'active_crew' => true,
                'station_name' => 'Mei Tan Quietyard',
                'skill_name' => 'Mei Tan Quietyard',
                'review_on' => '2026-12-25',
                'crew_note' => 'Construction Control Panel crew 3 · Mei Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 356.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Control Panel crew 4 · Sora Pham Quietyard · Quietyard'],
            [
                'role_title' => 'Construction Control Panel crew 4 · Sora Pham Quietyard · Quietyard',
                'active_crew' => false,
                'station_name' => 'Sora Pham Quietyard',
                'skill_name' => 'Sora Pham Quietyard',
                'review_on' => '2026-12-26',
                'crew_note' => 'Construction Control Panel crew 4 · Sora Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 380.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ConstructionControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Control Panel supply 1 · Minh Tan Quietyard · Quietyard'],
            [
                'sku_code' => 'Construction Control Panel supply 1 · Minh Tan Quietyard · Quietyard',
                'pack_qty' => 87,
                'last_cost' => 319.00,
                'lead_days' => 87,
                'next_delivery' => '2026-12-23',
                'tax_number' => 'Osaka Tax number 1'
            ]
        );
        ConstructionControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Control Panel supply 2 · Aya Pham Quietyard · Quietyard'],
            [
                'sku_code' => 'Construction Control Panel supply 2 · Aya Pham Quietyard · Quietyard',
                'pack_qty' => 2,
                'last_cost' => 343.00,
                'lead_days' => 2,
                'next_delivery' => '2026-12-24',
                'tax_number' => 'Osaka Tax number 2'
            ]
        );
        ConstructionControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Control Panel supply 3 · Wei Tan Quietyard · Quietyard'],
            [
                'sku_code' => 'Construction Control Panel supply 3 · Wei Tan Quietyard · Quietyard',
                'pack_qty' => 7,
                'last_cost' => 367.00,
                'lead_days' => 7,
                'next_delivery' => '2026-12-25',
                'tax_number' => 'Osaka Tax number 3'
            ]
        );
        ConstructionControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Construction Control Panel supply 4 · Haruto Pham Quietyard · Quietyard'],
            [
                'sku_code' => 'Construction Control Panel supply 4 · Haruto Pham Quietyard · Quietyard',
                'pack_qty' => 12,
                'last_cost' => 391.00,
                'lead_days' => 12,
                'next_delivery' => '2026-12-26',
                'tax_number' => 'Osaka Tax number 4'
            ]
        );
        ConstructionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Control Panel diary 1 · Linh Tan Quietyard · Quietyard'],
            [
                'owner_name' => 'Construction Control Panel diary 1 · Linh Tan Quietyard · Quietyard',
                'location_name' => 'Linh Tan Quietyard',
                'witness_name' => 'Linh Tan Quietyard',
                'minutes_spent' => 87,
                'diary_note' => 'Construction Control Panel diary 1 · Linh Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 330.00 JPY. It belongs on the Diary · Quietyard book and is not reused by another application.',
                'happened_at' => '2026-12-23 08:15:00'
            ]
        );
        ConstructionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Control Panel diary 2 · Jiwoo Pham Quietyard · Quietyard'],
            [
                'owner_name' => 'Construction Control Panel diary 2 · Jiwoo Pham Quietyard · Quietyard',
                'location_name' => 'Jiwoo Pham Quietyard',
                'witness_name' => 'Jiwoo Pham Quietyard',
                'minutes_spent' => 2,
                'diary_note' => 'Construction Control Panel diary 2 · Jiwoo Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 354.00 JPY. It belongs on the Diary · Quietyard book and is not reused by another application.',
                'happened_at' => '2026-12-24 09:15:00'
            ]
        );
        ConstructionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Control Panel diary 3 · An Tan Quietyard · Quietyard'],
            [
                'owner_name' => 'Construction Control Panel diary 3 · An Tan Quietyard · Quietyard',
                'location_name' => 'An Tan Quietyard',
                'witness_name' => 'An Tan Quietyard',
                'minutes_spent' => 7,
                'diary_note' => 'Construction Control Panel diary 3 · An Tan Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 378.00 JPY. It belongs on the Diary · Quietyard book and is not reused by another application.',
                'happened_at' => '2026-12-25 10:15:00'
            ]
        );
        ConstructionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Construction Control Panel diary 4 · Riku Pham Quietyard · Quietyard'],
            [
                'owner_name' => 'Construction Control Panel diary 4 · Riku Pham Quietyard · Quietyard',
                'location_name' => 'Riku Pham Quietyard',
                'witness_name' => 'Riku Pham Quietyard',
                'minutes_spent' => 12,
                'diary_note' => 'Construction Control Panel diary 4 · Riku Pham Quietyard · Quietyard is a construction row for Quietyard in Osaka, Japan. The amount on this row is 402.00 JPY. It belongs on the Diary · Quietyard book and is not reused by another application.',
                'happened_at' => '2026-12-26 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-control-panel-open'],
            [
                'title' => 'How Quietyard opens Construction Control Panel',
                'excerpt' => 'Construction Control Panel is the operating desk Quietyard uses in Osaka for construction work: customers, stock, money, and the people on the site.',
                'body' => 'Quietyard in Osaka runs Construction Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-control-panel-monday'],
            [
                'title' => 'Construction Control Panel Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Control Panel, then Money · Quietyard, then Diary · Quietyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
