<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SoilTrackerRecord;
use App\Models\SoilTrackerParty;
use App\Models\SoilTrackerCash;
use App\Models\SoilTrackerCrew;
use App\Models\SoilTrackerSupply;
use App\Models\SoilTrackerDiary;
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
                'name' => 'Umberpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000547',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@soil-tracker.test'],
            [
                'name' => 'Hana Tran Umberpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000005471',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@soil-tracker.test'],
            [
                'name' => 'Kenji Nguyen Umberpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000005472',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberpost',
            'legal_name' => 'Umberpost Soil Tracker',
            'tagline' => 'Soil Tracker in Jakarta',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '647 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000547',
            'company_email' => 'hello@soil-tracker.test',
            'whatsapp' => '6200000547',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'UMBE-0547',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SoilTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Soil Tracker record 1 · Hana Tran Umberpost · Umberpost'],
            [
                'field_code' => 'Soil Tracker record 1 · Hana Tran Umberpost · Umberpost',
                'crop_name' => 'Hana Tran Umberpost',
                'field_note' => 'Soil Tracker record 1 · Hana Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 833.00 IDR. It belongs on the Soil Tracker book and is not reused by another application.',
                'owner_name' => 'Hana Tran Umberpost',
                'external_ref' => 'Jakarta External reference 1',
                'sequence_no' => 9
            ]
        );
        SoilTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Soil Tracker record 2 · Kenji Nguyen Umberpost · Umberpost'],
            [
                'field_code' => 'Soil Tracker record 2 · Kenji Nguyen Umberpost · Umberpost',
                'crop_name' => 'Kenji Nguyen Umberpost',
                'field_note' => 'Soil Tracker record 2 · Kenji Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 857.00 IDR. It belongs on the Soil Tracker book and is not reused by another application.',
                'owner_name' => 'Kenji Nguyen Umberpost',
                'external_ref' => 'Jakarta External reference 2',
                'sequence_no' => 14
            ]
        );
        SoilTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Soil Tracker record 3 · Mei Tran Umberpost · Umberpost'],
            [
                'field_code' => 'Soil Tracker record 3 · Mei Tran Umberpost · Umberpost',
                'crop_name' => 'Mei Tran Umberpost',
                'field_note' => 'Soil Tracker record 3 · Mei Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 881.00 IDR. It belongs on the Soil Tracker book and is not reused by another application.',
                'owner_name' => 'Mei Tran Umberpost',
                'external_ref' => 'Jakarta External reference 3',
                'sequence_no' => 19
            ]
        );
        SoilTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Soil Tracker record 4 · Sora Nguyen Umberpost · Umberpost'],
            [
                'field_code' => 'Soil Tracker record 4 · Sora Nguyen Umberpost · Umberpost',
                'crop_name' => 'Sora Nguyen Umberpost',
                'field_note' => 'Soil Tracker record 4 · Sora Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 905.00 IDR. It belongs on the Soil Tracker book and is not reused by another application.',
                'owner_name' => 'Sora Nguyen Umberpost',
                'external_ref' => 'Jakarta External reference 4',
                'sequence_no' => 24
            ]
        );
        SoilTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Soil Tracker party 1 · Minh Tran Umberpost · Umberpost'],
            [
                'account_name' => 'Soil Tracker party 1 · Minh Tran Umberpost · Umberpost',
                'contact_name' => 'Minh Tran Umberpost',
                'account_note' => 'Soil Tracker party 1 · Minh Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 844.00 IDR. It belongs on the Accounts · Soil Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-08',
                'approved_flag' => true,
                'source_name' => 'Minh Tran Umberpost'
            ]
        );
        SoilTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Soil Tracker party 2 · Aya Nguyen Umberpost · Umberpost'],
            [
                'account_name' => 'Soil Tracker party 2 · Aya Nguyen Umberpost · Umberpost',
                'contact_name' => 'Aya Nguyen Umberpost',
                'account_note' => 'Soil Tracker party 2 · Aya Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 868.00 IDR. It belongs on the Accounts · Soil Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-09',
                'approved_flag' => false,
                'source_name' => 'Aya Nguyen Umberpost'
            ]
        );
        SoilTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Soil Tracker party 3 · Wei Tran Umberpost · Umberpost'],
            [
                'account_name' => 'Soil Tracker party 3 · Wei Tran Umberpost · Umberpost',
                'contact_name' => 'Wei Tran Umberpost',
                'account_note' => 'Soil Tracker party 3 · Wei Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 892.00 IDR. It belongs on the Accounts · Soil Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-10',
                'approved_flag' => true,
                'source_name' => 'Wei Tran Umberpost'
            ]
        );
        SoilTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Soil Tracker party 4 · Haruto Nguyen Umberpost · Umberpost'],
            [
                'account_name' => 'Soil Tracker party 4 · Haruto Nguyen Umberpost · Umberpost',
                'contact_name' => 'Haruto Nguyen Umberpost',
                'account_note' => 'Soil Tracker party 4 · Haruto Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 916.00 IDR. It belongs on the Accounts · Soil Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-11',
                'approved_flag' => false,
                'source_name' => 'Haruto Nguyen Umberpost'
            ]
        );
        SoilTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Soil Tracker cash 1 · Linh Tran Umberpost · Umberpost'],
            [
                'money_title' => 'Soil Tracker cash 1 · Linh Tran Umberpost · Umberpost',
                'issued_on' => '2026-12-08',
                'paid_amount' => 855.00,
                'money_state' => 'draft',
                'reference_code' => 'Jakarta Reference 1',
                'currency_code' => 'Jakarta Currency 1'
            ]
        );
        SoilTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Soil Tracker cash 2 · Jiwoo Nguyen Umberpost · Umberpost'],
            [
                'money_title' => 'Soil Tracker cash 2 · Jiwoo Nguyen Umberpost · Umberpost',
                'issued_on' => '2026-12-09',
                'paid_amount' => 879.00,
                'money_state' => 'sent',
                'reference_code' => 'Jakarta Reference 2',
                'currency_code' => 'Jakarta Currency 2'
            ]
        );
        SoilTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Soil Tracker cash 3 · An Tran Umberpost · Umberpost'],
            [
                'money_title' => 'Soil Tracker cash 3 · An Tran Umberpost · Umberpost',
                'issued_on' => '2026-12-10',
                'paid_amount' => 903.00,
                'money_state' => 'partial',
                'reference_code' => 'Jakarta Reference 3',
                'currency_code' => 'Jakarta Currency 3'
            ]
        );
        SoilTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Soil Tracker cash 4 · Riku Nguyen Umberpost · Umberpost'],
            [
                'money_title' => 'Soil Tracker cash 4 · Riku Nguyen Umberpost · Umberpost',
                'issued_on' => '2026-12-11',
                'paid_amount' => 927.00,
                'money_state' => 'paid',
                'reference_code' => 'Jakarta Reference 4',
                'currency_code' => 'Jakarta Currency 4'
            ]
        );
        SoilTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Soil Tracker crew 1 · Hana Tran Umberpost · Umberpost'],
            [
                'crew_name' => 'Soil Tracker crew 1 · Hana Tran Umberpost · Umberpost',
                'shift_name' => 'open',
                'station_name' => 'Hana Tran Umberpost',
                'review_on' => '2026-12-08',
                'badge_code' => 'Jakarta Badge 1',
                'language_name' => 'Hana Tran Umberpost'
            ]
        );
        SoilTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Soil Tracker crew 2 · Kenji Nguyen Umberpost · Umberpost'],
            [
                'crew_name' => 'Soil Tracker crew 2 · Kenji Nguyen Umberpost · Umberpost',
                'shift_name' => 'mid',
                'station_name' => 'Kenji Nguyen Umberpost',
                'review_on' => '2026-12-09',
                'badge_code' => 'Jakarta Badge 2',
                'language_name' => 'Kenji Nguyen Umberpost'
            ]
        );
        SoilTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Soil Tracker crew 3 · Mei Tran Umberpost · Umberpost'],
            [
                'crew_name' => 'Soil Tracker crew 3 · Mei Tran Umberpost · Umberpost',
                'shift_name' => 'close',
                'station_name' => 'Mei Tran Umberpost',
                'review_on' => '2026-12-10',
                'badge_code' => 'Jakarta Badge 3',
                'language_name' => 'Mei Tran Umberpost'
            ]
        );
        SoilTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Soil Tracker crew 4 · Sora Nguyen Umberpost · Umberpost'],
            [
                'crew_name' => 'Soil Tracker crew 4 · Sora Nguyen Umberpost · Umberpost',
                'shift_name' => 'night',
                'station_name' => 'Sora Nguyen Umberpost',
                'review_on' => '2026-12-11',
                'badge_code' => 'Jakarta Badge 4',
                'language_name' => 'Sora Nguyen Umberpost'
            ]
        );
        SoilTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Soil Tracker supply 1 · Minh Tran Umberpost · Umberpost'],
            [
                'supplier_name' => 'Soil Tracker supply 1 · Minh Tran Umberpost · Umberpost',
                'pack_qty' => 9,
                'last_cost' => 877.00,
                'preferred' => true,
                'contact_name' => 'Minh Tran Umberpost',
                'contract_until' => '2026-12-08'
            ]
        );
        SoilTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Soil Tracker supply 2 · Aya Nguyen Umberpost · Umberpost'],
            [
                'supplier_name' => 'Soil Tracker supply 2 · Aya Nguyen Umberpost · Umberpost',
                'pack_qty' => 14,
                'last_cost' => 901.00,
                'preferred' => false,
                'contact_name' => 'Aya Nguyen Umberpost',
                'contract_until' => '2026-12-09'
            ]
        );
        SoilTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Soil Tracker supply 3 · Wei Tran Umberpost · Umberpost'],
            [
                'supplier_name' => 'Soil Tracker supply 3 · Wei Tran Umberpost · Umberpost',
                'pack_qty' => 19,
                'last_cost' => 925.00,
                'preferred' => true,
                'contact_name' => 'Wei Tran Umberpost',
                'contract_until' => '2026-12-10'
            ]
        );
        SoilTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Soil Tracker supply 4 · Haruto Nguyen Umberpost · Umberpost'],
            [
                'supplier_name' => 'Soil Tracker supply 4 · Haruto Nguyen Umberpost · Umberpost',
                'pack_qty' => 24,
                'last_cost' => 949.00,
                'preferred' => false,
                'contact_name' => 'Haruto Nguyen Umberpost',
                'contract_until' => '2026-12-11'
            ]
        );
        SoilTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Soil Tracker diary 1 · Linh Tran Umberpost · Umberpost'],
            [
                'entry_title' => 'Soil Tracker diary 1 · Linh Tran Umberpost · Umberpost',
                'owner_name' => 'Linh Tran Umberpost',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Soil Tracker diary 1 · Linh Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 888.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.',
                'witness_name' => 'Linh Tran Umberpost',
                'diary_note' => 'Soil Tracker diary 1 · Linh Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 888.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.'
            ]
        );
        SoilTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Soil Tracker diary 2 · Jiwoo Nguyen Umberpost · Umberpost'],
            [
                'entry_title' => 'Soil Tracker diary 2 · Jiwoo Nguyen Umberpost · Umberpost',
                'owner_name' => 'Jiwoo Nguyen Umberpost',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Soil Tracker diary 2 · Jiwoo Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 912.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.',
                'witness_name' => 'Jiwoo Nguyen Umberpost',
                'diary_note' => 'Soil Tracker diary 2 · Jiwoo Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 912.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.'
            ]
        );
        SoilTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Soil Tracker diary 3 · An Tran Umberpost · Umberpost'],
            [
                'entry_title' => 'Soil Tracker diary 3 · An Tran Umberpost · Umberpost',
                'owner_name' => 'An Tran Umberpost',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Soil Tracker diary 3 · An Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 936.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.',
                'witness_name' => 'An Tran Umberpost',
                'diary_note' => 'Soil Tracker diary 3 · An Tran Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 936.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.'
            ]
        );
        SoilTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Soil Tracker diary 4 · Riku Nguyen Umberpost · Umberpost'],
            [
                'entry_title' => 'Soil Tracker diary 4 · Riku Nguyen Umberpost · Umberpost',
                'owner_name' => 'Riku Nguyen Umberpost',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Soil Tracker diary 4 · Riku Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 960.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.',
                'witness_name' => 'Riku Nguyen Umberpost',
                'diary_note' => 'Soil Tracker diary 4 · Riku Nguyen Umberpost · Umberpost is a agriculture row for Umberpost in Jakarta, Indonesia. The amount on this row is 960.00 IDR. It belongs on the Diary · Umberpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'soil-tracker-open'],
            [
                'title' => 'How Umberpost opens Soil Tracker',
                'excerpt' => 'Umberpost keeps Soil Tracker on one screen so a agriculture team in Jakarta can see jobs, stock, and cash together.',
                'body' => 'Umberpost in Jakarta runs Soil Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'soil-tracker-monday'],
            [
                'title' => 'Soil Tracker Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Soil Tracker, then Money · Umberpost, then Diary · Umberpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
