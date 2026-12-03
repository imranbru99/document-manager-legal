<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentManagerLegalRecord;
use App\Models\DocumentManagerLegalParty;
use App\Models\DocumentManagerLegalCash;
use App\Models\DocumentManagerLegalCrew;
use App\Models\DocumentManagerLegalSupply;
use App\Models\DocumentManagerLegalDiary;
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
                'name' => 'Cedargate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000603',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@document-manager-legal.test'],
            [
                'name' => 'Amina Chowdhury Cedargate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000006031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@document-manager-legal.test'],
            [
                'name' => 'Yusuf Ahmed Cedargate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000006032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedargate',
            'legal_name' => 'Cedargate Document Manager Legal',
            'tagline' => 'Document Manager Legal in Colombo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '703 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000603',
            'company_email' => 'hello@document-manager-legal.test',
            'whatsapp' => '9400000603',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'CEDA-0603',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DocumentManagerLegalRecord::query()->updateOrCreate(
            ['matter_code' => 'Document Manager Legal record 1 · Amina Chowdhury Cedargate · Cedargate'],
            [
                'matter_code' => 'Document Manager Legal record 1 · Amina Chowdhury Cedargate · Cedargate',
                'client_name' => 'Amina Chowdhury Cedargate',
                'money_amount' => 1897.00,
                'window_end' => '2026-12-10 08:15:00',
                'condition_note' => 'Document Manager Legal record 1 · Amina Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1897.00 LKR. It belongs on the Document Manager Legal book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        DocumentManagerLegalRecord::query()->updateOrCreate(
            ['matter_code' => 'Document Manager Legal record 2 · Yusuf Ahmed Cedargate · Cedargate'],
            [
                'matter_code' => 'Document Manager Legal record 2 · Yusuf Ahmed Cedargate · Cedargate',
                'client_name' => 'Yusuf Ahmed Cedargate',
                'money_amount' => 1921.00,
                'window_end' => '2026-12-11 09:15:00',
                'condition_note' => 'Document Manager Legal record 2 · Yusuf Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1921.00 LKR. It belongs on the Document Manager Legal book and is not reused by another application.',
                'renewal_on' => '2026-12-11'
            ]
        );
        DocumentManagerLegalRecord::query()->updateOrCreate(
            ['matter_code' => 'Document Manager Legal record 3 · Noor Chowdhury Cedargate · Cedargate'],
            [
                'matter_code' => 'Document Manager Legal record 3 · Noor Chowdhury Cedargate · Cedargate',
                'client_name' => 'Noor Chowdhury Cedargate',
                'money_amount' => 1945.00,
                'window_end' => '2026-12-12 10:15:00',
                'condition_note' => 'Document Manager Legal record 3 · Noor Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1945.00 LKR. It belongs on the Document Manager Legal book and is not reused by another application.',
                'renewal_on' => '2026-12-12'
            ]
        );
        DocumentManagerLegalRecord::query()->updateOrCreate(
            ['matter_code' => 'Document Manager Legal record 4 · Farid Ahmed Cedargate · Cedargate'],
            [
                'matter_code' => 'Document Manager Legal record 4 · Farid Ahmed Cedargate · Cedargate',
                'client_name' => 'Farid Ahmed Cedargate',
                'money_amount' => 1969.00,
                'window_end' => '2026-12-13 11:15:00',
                'condition_note' => 'Document Manager Legal record 4 · Farid Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1969.00 LKR. It belongs on the Document Manager Legal book and is not reused by another application.',
                'renewal_on' => '2026-12-13'
            ]
        );
        DocumentManagerLegalParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Legal party 1 · Hana Chowdhury Cedargate · Cedargate'],
            [
                'account_name' => 'Document Manager Legal party 1 · Hana Chowdhury Cedargate · Cedargate',
                'contact_name' => 'Hana Chowdhury Cedargate',
                'reference_code' => 'Colombo Reference 1',
                'opened_on' => '2026-12-10',
                'window_end' => '2026-12-10 08:15:00',
                'sequence_no' => 65
            ]
        );
        DocumentManagerLegalParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Legal party 2 · Imran Ahmed Cedargate · Cedargate'],
            [
                'account_name' => 'Document Manager Legal party 2 · Imran Ahmed Cedargate · Cedargate',
                'contact_name' => 'Imran Ahmed Cedargate',
                'reference_code' => 'Colombo Reference 2',
                'opened_on' => '2026-12-11',
                'window_end' => '2026-12-11 09:15:00',
                'sequence_no' => 70
            ]
        );
        DocumentManagerLegalParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Legal party 3 · Sadia Chowdhury Cedargate · Cedargate'],
            [
                'account_name' => 'Document Manager Legal party 3 · Sadia Chowdhury Cedargate · Cedargate',
                'contact_name' => 'Sadia Chowdhury Cedargate',
                'reference_code' => 'Colombo Reference 3',
                'opened_on' => '2026-12-12',
                'window_end' => '2026-12-12 10:15:00',
                'sequence_no' => 75
            ]
        );
        DocumentManagerLegalParty::query()->updateOrCreate(
            ['account_name' => 'Document Manager Legal party 4 · Rahim Ahmed Cedargate · Cedargate'],
            [
                'account_name' => 'Document Manager Legal party 4 · Rahim Ahmed Cedargate · Cedargate',
                'contact_name' => 'Rahim Ahmed Cedargate',
                'reference_code' => 'Colombo Reference 4',
                'opened_on' => '2026-12-13',
                'window_end' => '2026-12-13 11:15:00',
                'sequence_no' => 80
            ]
        );
        DocumentManagerLegalCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Legal cash 1 · Lamia Chowdhury Cedargate · Cedargate'],
            [
                'money_title' => 'Document Manager Legal cash 1 · Lamia Chowdhury Cedargate · Cedargate',
                'net_amount' => 1919.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        DocumentManagerLegalCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Legal cash 2 · Kabir Ahmed Cedargate · Cedargate'],
            [
                'money_title' => 'Document Manager Legal cash 2 · Kabir Ahmed Cedargate · Cedargate',
                'net_amount' => 1943.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        DocumentManagerLegalCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Legal cash 3 · Nusrat Chowdhury Cedargate · Cedargate'],
            [
                'money_title' => 'Document Manager Legal cash 3 · Nusrat Chowdhury Cedargate · Cedargate',
                'net_amount' => 1967.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        DocumentManagerLegalCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Legal cash 4 · Tariq Ahmed Cedargate · Cedargate'],
            [
                'money_title' => 'Document Manager Legal cash 4 · Tariq Ahmed Cedargate · Cedargate',
                'net_amount' => 1991.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        DocumentManagerLegalCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Legal crew 1 · Amina Chowdhury Cedargate · Cedargate'],
            [
                'crew_name' => 'Document Manager Legal crew 1 · Amina Chowdhury Cedargate · Cedargate',
                'hired_on' => '2026-12-10',
                'hours_week' => 65,
                'overtime_ok' => true,
                'crew_note' => 'Document Manager Legal crew 1 · Amina Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1930.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'language_name' => 'Amina Chowdhury Cedargate'
            ]
        );
        DocumentManagerLegalCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Legal crew 2 · Yusuf Ahmed Cedargate · Cedargate'],
            [
                'crew_name' => 'Document Manager Legal crew 2 · Yusuf Ahmed Cedargate · Cedargate',
                'hired_on' => '2026-12-11',
                'hours_week' => 70,
                'overtime_ok' => false,
                'crew_note' => 'Document Manager Legal crew 2 · Yusuf Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1954.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'language_name' => 'Yusuf Ahmed Cedargate'
            ]
        );
        DocumentManagerLegalCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Legal crew 3 · Noor Chowdhury Cedargate · Cedargate'],
            [
                'crew_name' => 'Document Manager Legal crew 3 · Noor Chowdhury Cedargate · Cedargate',
                'hired_on' => '2026-12-12',
                'hours_week' => 75,
                'overtime_ok' => true,
                'crew_note' => 'Document Manager Legal crew 3 · Noor Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1978.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'language_name' => 'Noor Chowdhury Cedargate'
            ]
        );
        DocumentManagerLegalCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Legal crew 4 · Farid Ahmed Cedargate · Cedargate'],
            [
                'crew_name' => 'Document Manager Legal crew 4 · Farid Ahmed Cedargate · Cedargate',
                'hired_on' => '2026-12-13',
                'hours_week' => 80,
                'overtime_ok' => false,
                'crew_note' => 'Document Manager Legal crew 4 · Farid Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2002.00 LKR. It belongs on the Crew · Colombo book and is not reused by another application.',
                'language_name' => 'Farid Ahmed Cedargate'
            ]
        );
        DocumentManagerLegalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Legal supply 1 · Hana Chowdhury Cedargate · Cedargate'],
            [
                'supplier_name' => 'Document Manager Legal supply 1 · Hana Chowdhury Cedargate · Cedargate',
                'lead_days' => 65,
                'warehouse_name' => 'Hana Chowdhury Cedargate',
                'supply_note' => 'Document Manager Legal supply 1 · Hana Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1941.00 LKR. It belongs on the Suppliers · Document Manager Legal book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 1',
                'currency_code' => 'Colombo Currency 1'
            ]
        );
        DocumentManagerLegalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Legal supply 2 · Imran Ahmed Cedargate · Cedargate'],
            [
                'supplier_name' => 'Document Manager Legal supply 2 · Imran Ahmed Cedargate · Cedargate',
                'lead_days' => 70,
                'warehouse_name' => 'Imran Ahmed Cedargate',
                'supply_note' => 'Document Manager Legal supply 2 · Imran Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1965.00 LKR. It belongs on the Suppliers · Document Manager Legal book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 2',
                'currency_code' => 'Colombo Currency 2'
            ]
        );
        DocumentManagerLegalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Legal supply 3 · Sadia Chowdhury Cedargate · Cedargate'],
            [
                'supplier_name' => 'Document Manager Legal supply 3 · Sadia Chowdhury Cedargate · Cedargate',
                'lead_days' => 75,
                'warehouse_name' => 'Sadia Chowdhury Cedargate',
                'supply_note' => 'Document Manager Legal supply 3 · Sadia Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1989.00 LKR. It belongs on the Suppliers · Document Manager Legal book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 3',
                'currency_code' => 'Colombo Currency 3'
            ]
        );
        DocumentManagerLegalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Legal supply 4 · Rahim Ahmed Cedargate · Cedargate'],
            [
                'supplier_name' => 'Document Manager Legal supply 4 · Rahim Ahmed Cedargate · Cedargate',
                'lead_days' => 80,
                'warehouse_name' => 'Rahim Ahmed Cedargate',
                'supply_note' => 'Document Manager Legal supply 4 · Rahim Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2013.00 LKR. It belongs on the Suppliers · Document Manager Legal book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 4',
                'currency_code' => 'Colombo Currency 4'
            ]
        );
        DocumentManagerLegalDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Legal diary 1 · Lamia Chowdhury Cedargate · Cedargate'],
            [
                'entry_title' => 'Document Manager Legal diary 1 · Lamia Chowdhury Cedargate · Cedargate',
                'entry_body' => 'Document Manager Legal diary 1 · Lamia Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1952.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Lamia Chowdhury Cedargate',
                'attachment_ref' => 'Colombo File reference 1',
                'diary_note' => 'Document Manager Legal diary 1 · Lamia Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1952.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.'
            ]
        );
        DocumentManagerLegalDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Legal diary 2 · Kabir Ahmed Cedargate · Cedargate'],
            [
                'entry_title' => 'Document Manager Legal diary 2 · Kabir Ahmed Cedargate · Cedargate',
                'entry_body' => 'Document Manager Legal diary 2 · Kabir Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1976.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Kabir Ahmed Cedargate',
                'attachment_ref' => 'Colombo File reference 2',
                'diary_note' => 'Document Manager Legal diary 2 · Kabir Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 1976.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.'
            ]
        );
        DocumentManagerLegalDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Legal diary 3 · Nusrat Chowdhury Cedargate · Cedargate'],
            [
                'entry_title' => 'Document Manager Legal diary 3 · Nusrat Chowdhury Cedargate · Cedargate',
                'entry_body' => 'Document Manager Legal diary 3 · Nusrat Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2000.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nusrat Chowdhury Cedargate',
                'attachment_ref' => 'Colombo File reference 3',
                'diary_note' => 'Document Manager Legal diary 3 · Nusrat Chowdhury Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2000.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.'
            ]
        );
        DocumentManagerLegalDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Legal diary 4 · Tariq Ahmed Cedargate · Cedargate'],
            [
                'entry_title' => 'Document Manager Legal diary 4 · Tariq Ahmed Cedargate · Cedargate',
                'entry_body' => 'Document Manager Legal diary 4 · Tariq Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2024.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Tariq Ahmed Cedargate',
                'attachment_ref' => 'Colombo File reference 4',
                'diary_note' => 'Document Manager Legal diary 4 · Tariq Ahmed Cedargate · Cedargate is a professional services row for Cedargate in Colombo, Sri Lanka. The amount on this row is 2024.00 LKR. It belongs on the Diary · Cedargate book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'document-manager-legal-open'],
            [
                'title' => 'How Cedargate opens Document Manager Legal',
                'excerpt' => 'Cedargate keeps Document Manager Legal on one screen so a professional services team in Colombo can see jobs, stock, and cash together.',
                'body' => 'Cedargate in Colombo runs Document Manager Legal from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'document-manager-legal-monday'],
            [
                'title' => 'Document Manager Legal Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Document Manager Legal, then Money · Cedargate, then Diary · Cedargate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
