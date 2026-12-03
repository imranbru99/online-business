<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\OnlineBusinessRecord;
use App\Models\OnlineBusinessParty;
use App\Models\OnlineBusinessCash;
use App\Models\OnlineBusinessCrew;
use App\Models\OnlineBusinessSupply;
use App\Models\OnlineBusinessDiary;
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
                'name' => 'Copperwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000957',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@online-business.test'],
            [
                'name' => 'Hana Tran Copperwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000009571',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@online-business.test'],
            [
                'name' => 'Kenji Nguyen Copperwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000009572',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperwest',
            'legal_name' => 'Copperwest Online Business',
            'tagline' => 'Online Business in Shanghai',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '1057 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000957',
            'company_email' => 'hello@online-business.test',
            'whatsapp' => '8600000957',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'COPP-0957',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                OnlineBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Online Business record 1 · Hana Tran Copperwest · Copperwest'],
            [
                'job_title' => 'Online Business record 1 · Hana Tran Copperwest · Copperwest',
                'booked_for' => '2026-12-13 08:15:00',
                'due_on' => '2026-12-13',
                'desk_note' => 'Online Business record 1 · Hana Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3823.00 CNY. It belongs on the Online Business book and is not reused by another application.',
                'quantity_count' => 59,
                'condition_note' => 'Online Business record 1 · Hana Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3823.00 CNY. It belongs on the Online Business book and is not reused by another application.'
            ]
        );
        OnlineBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Online Business record 2 · Kenji Nguyen Copperwest · Copperwest'],
            [
                'job_title' => 'Online Business record 2 · Kenji Nguyen Copperwest · Copperwest',
                'booked_for' => '2026-12-14 09:15:00',
                'due_on' => '2026-12-14',
                'desk_note' => 'Online Business record 2 · Kenji Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3847.00 CNY. It belongs on the Online Business book and is not reused by another application.',
                'quantity_count' => 64,
                'condition_note' => 'Online Business record 2 · Kenji Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3847.00 CNY. It belongs on the Online Business book and is not reused by another application.'
            ]
        );
        OnlineBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Online Business record 3 · Mei Tran Copperwest · Copperwest'],
            [
                'job_title' => 'Online Business record 3 · Mei Tran Copperwest · Copperwest',
                'booked_for' => '2026-12-15 10:15:00',
                'due_on' => '2026-12-15',
                'desk_note' => 'Online Business record 3 · Mei Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3871.00 CNY. It belongs on the Online Business book and is not reused by another application.',
                'quantity_count' => 69,
                'condition_note' => 'Online Business record 3 · Mei Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3871.00 CNY. It belongs on the Online Business book and is not reused by another application.'
            ]
        );
        OnlineBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Online Business record 4 · Sora Nguyen Copperwest · Copperwest'],
            [
                'job_title' => 'Online Business record 4 · Sora Nguyen Copperwest · Copperwest',
                'booked_for' => '2026-12-16 11:15:00',
                'due_on' => '2026-12-16',
                'desk_note' => 'Online Business record 4 · Sora Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3895.00 CNY. It belongs on the Online Business book and is not reused by another application.',
                'quantity_count' => 74,
                'condition_note' => 'Online Business record 4 · Sora Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3895.00 CNY. It belongs on the Online Business book and is not reused by another application.'
            ]
        );
        OnlineBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Online Business party 1 · Minh Tran Copperwest · Copperwest'],
            [
                'account_name' => 'Online Business party 1 · Minh Tran Copperwest · Copperwest',
                'phone_no' => 'Shanghai Phone 1',
                'city_name' => 'Minh Tran Copperwest',
                'due_on' => '2026-12-13',
                'window_end' => '2026-12-13 08:15:00',
                'renewal_on' => '2026-12-13'
            ]
        );
        OnlineBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Online Business party 2 · Aya Nguyen Copperwest · Copperwest'],
            [
                'account_name' => 'Online Business party 2 · Aya Nguyen Copperwest · Copperwest',
                'phone_no' => 'Shanghai Phone 2',
                'city_name' => 'Aya Nguyen Copperwest',
                'due_on' => '2026-12-14',
                'window_end' => '2026-12-14 09:15:00',
                'renewal_on' => '2026-12-14'
            ]
        );
        OnlineBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Online Business party 3 · Wei Tran Copperwest · Copperwest'],
            [
                'account_name' => 'Online Business party 3 · Wei Tran Copperwest · Copperwest',
                'phone_no' => 'Shanghai Phone 3',
                'city_name' => 'Wei Tran Copperwest',
                'due_on' => '2026-12-15',
                'window_end' => '2026-12-15 10:15:00',
                'renewal_on' => '2026-12-15'
            ]
        );
        OnlineBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Online Business party 4 · Haruto Nguyen Copperwest · Copperwest'],
            [
                'account_name' => 'Online Business party 4 · Haruto Nguyen Copperwest · Copperwest',
                'phone_no' => 'Shanghai Phone 4',
                'city_name' => 'Haruto Nguyen Copperwest',
                'due_on' => '2026-12-16',
                'window_end' => '2026-12-16 11:15:00',
                'renewal_on' => '2026-12-16'
            ]
        );
        OnlineBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Online Business cash 1 · Linh Tran Copperwest · Copperwest'],
            [
                'money_title' => 'Online Business cash 1 · Linh Tran Copperwest · Copperwest',
                'payer_name' => 'Linh Tran Copperwest',
                'due_on' => '2026-12-13',
                'receipt_sent' => true,
                'currency_code' => 'Shanghai Currency 1',
                'money_note' => 'Online Business cash 1 · Linh Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3845.00 CNY. It belongs on the Money · Copperwest book and is not reused by another application.'
            ]
        );
        OnlineBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Online Business cash 2 · Jiwoo Nguyen Copperwest · Copperwest'],
            [
                'money_title' => 'Online Business cash 2 · Jiwoo Nguyen Copperwest · Copperwest',
                'payer_name' => 'Jiwoo Nguyen Copperwest',
                'due_on' => '2026-12-14',
                'receipt_sent' => false,
                'currency_code' => 'Shanghai Currency 2',
                'money_note' => 'Online Business cash 2 · Jiwoo Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3869.00 CNY. It belongs on the Money · Copperwest book and is not reused by another application.'
            ]
        );
        OnlineBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Online Business cash 3 · An Tran Copperwest · Copperwest'],
            [
                'money_title' => 'Online Business cash 3 · An Tran Copperwest · Copperwest',
                'payer_name' => 'An Tran Copperwest',
                'due_on' => '2026-12-15',
                'receipt_sent' => true,
                'currency_code' => 'Shanghai Currency 3',
                'money_note' => 'Online Business cash 3 · An Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3893.00 CNY. It belongs on the Money · Copperwest book and is not reused by another application.'
            ]
        );
        OnlineBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Online Business cash 4 · Riku Nguyen Copperwest · Copperwest'],
            [
                'money_title' => 'Online Business cash 4 · Riku Nguyen Copperwest · Copperwest',
                'payer_name' => 'Riku Nguyen Copperwest',
                'due_on' => '2026-12-16',
                'receipt_sent' => false,
                'currency_code' => 'Shanghai Currency 4',
                'money_note' => 'Online Business cash 4 · Riku Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3917.00 CNY. It belongs on the Money · Copperwest book and is not reused by another application.'
            ]
        );
        OnlineBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Business crew 1 · Hana Tran Copperwest · Copperwest'],
            [
                'crew_name' => 'Online Business crew 1 · Hana Tran Copperwest · Copperwest',
                'role_title' => 'Shanghai Role title 1',
                'phone_no' => 'Shanghai Phone 1',
                'station_name' => 'Hana Tran Copperwest',
                'overtime_ok' => true,
                'language_name' => 'Hana Tran Copperwest'
            ]
        );
        OnlineBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Business crew 2 · Kenji Nguyen Copperwest · Copperwest'],
            [
                'crew_name' => 'Online Business crew 2 · Kenji Nguyen Copperwest · Copperwest',
                'role_title' => 'Shanghai Role title 2',
                'phone_no' => 'Shanghai Phone 2',
                'station_name' => 'Kenji Nguyen Copperwest',
                'overtime_ok' => false,
                'language_name' => 'Kenji Nguyen Copperwest'
            ]
        );
        OnlineBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Business crew 3 · Mei Tran Copperwest · Copperwest'],
            [
                'crew_name' => 'Online Business crew 3 · Mei Tran Copperwest · Copperwest',
                'role_title' => 'Shanghai Role title 3',
                'phone_no' => 'Shanghai Phone 3',
                'station_name' => 'Mei Tran Copperwest',
                'overtime_ok' => true,
                'language_name' => 'Mei Tran Copperwest'
            ]
        );
        OnlineBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Online Business crew 4 · Sora Nguyen Copperwest · Copperwest'],
            [
                'crew_name' => 'Online Business crew 4 · Sora Nguyen Copperwest · Copperwest',
                'role_title' => 'Shanghai Role title 4',
                'phone_no' => 'Shanghai Phone 4',
                'station_name' => 'Sora Nguyen Copperwest',
                'overtime_ok' => false,
                'language_name' => 'Sora Nguyen Copperwest'
            ]
        );
        OnlineBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Business supply 1 · Minh Tran Copperwest · Copperwest'],
            [
                'supplier_name' => 'Online Business supply 1 · Minh Tran Copperwest · Copperwest',
                'item_name' => 'Minh Tran Copperwest',
                'lead_days' => 59,
                'min_order' => 59,
                'contract_until' => '2026-12-13',
                'currency_code' => 'Shanghai Currency 1'
            ]
        );
        OnlineBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Business supply 2 · Aya Nguyen Copperwest · Copperwest'],
            [
                'supplier_name' => 'Online Business supply 2 · Aya Nguyen Copperwest · Copperwest',
                'item_name' => 'Aya Nguyen Copperwest',
                'lead_days' => 64,
                'min_order' => 64,
                'contract_until' => '2026-12-14',
                'currency_code' => 'Shanghai Currency 2'
            ]
        );
        OnlineBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Business supply 3 · Wei Tran Copperwest · Copperwest'],
            [
                'supplier_name' => 'Online Business supply 3 · Wei Tran Copperwest · Copperwest',
                'item_name' => 'Wei Tran Copperwest',
                'lead_days' => 69,
                'min_order' => 69,
                'contract_until' => '2026-12-15',
                'currency_code' => 'Shanghai Currency 3'
            ]
        );
        OnlineBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Online Business supply 4 · Haruto Nguyen Copperwest · Copperwest'],
            [
                'supplier_name' => 'Online Business supply 4 · Haruto Nguyen Copperwest · Copperwest',
                'item_name' => 'Haruto Nguyen Copperwest',
                'lead_days' => 74,
                'min_order' => 74,
                'contract_until' => '2026-12-16',
                'currency_code' => 'Shanghai Currency 4'
            ]
        );
        OnlineBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Business diary 1 · Linh Tran Copperwest · Copperwest'],
            [
                'entry_title' => 'Online Business diary 1 · Linh Tran Copperwest · Copperwest',
                'happened_on' => '2026-12-13',
                'entry_body' => 'Online Business diary 1 · Linh Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3878.00 CNY. It belongs on the Diary · Copperwest book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 3878.00,
                'next_step' => 'Shanghai Next step 1'
            ]
        );
        OnlineBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Business diary 2 · Jiwoo Nguyen Copperwest · Copperwest'],
            [
                'entry_title' => 'Online Business diary 2 · Jiwoo Nguyen Copperwest · Copperwest',
                'happened_on' => '2026-12-14',
                'entry_body' => 'Online Business diary 2 · Jiwoo Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3902.00 CNY. It belongs on the Diary · Copperwest book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 3902.00,
                'next_step' => 'Shanghai Next step 2'
            ]
        );
        OnlineBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Business diary 3 · An Tran Copperwest · Copperwest'],
            [
                'entry_title' => 'Online Business diary 3 · An Tran Copperwest · Copperwest',
                'happened_on' => '2026-12-15',
                'entry_body' => 'Online Business diary 3 · An Tran Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3926.00 CNY. It belongs on the Diary · Copperwest book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 3926.00,
                'next_step' => 'Shanghai Next step 3'
            ]
        );
        OnlineBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Online Business diary 4 · Riku Nguyen Copperwest · Copperwest'],
            [
                'entry_title' => 'Online Business diary 4 · Riku Nguyen Copperwest · Copperwest',
                'happened_on' => '2026-12-16',
                'entry_body' => 'Online Business diary 4 · Riku Nguyen Copperwest · Copperwest is a local business row for Copperwest in Shanghai, China. The amount on this row is 3950.00 CNY. It belongs on the Diary · Copperwest book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 3950.00,
                'next_step' => 'Shanghai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'online-business-open'],
            [
                'title' => 'How Copperwest opens Online Business',
                'excerpt' => 'Open Copperwest when the desk in Shanghai needs Online Business handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Copperwest in Shanghai runs Online Business from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'online-business-monday'],
            [
                'title' => 'Online Business Monday checklist',
                'category' => 'local business',
                'body' => 'Open Online Business, then Money · Copperwest, then Diary · Copperwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
