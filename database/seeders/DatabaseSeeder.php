<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EmployeeTrackerConstructionRecord;
use App\Models\EmployeeTrackerConstructionParty;
use App\Models\EmployeeTrackerConstructionCash;
use App\Models\EmployeeTrackerConstructionCrew;
use App\Models\EmployeeTrackerConstructionSupply;
use App\Models\EmployeeTrackerConstructionDiary;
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
                'name' => 'Marrowforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000239',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@employee-tracker-construction.test'],
            [
                'name' => 'Mateo Oliveira Marrowforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000002391',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@employee-tracker-construction.test'],
            [
                'name' => 'Sofia Santos Marrowforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000002392',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowforge',
            'legal_name' => 'Marrowforge Employee Tracker Construction',
            'tagline' => 'Employee Tracker Construction in Sao Paulo',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '339 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000239',
            'company_email' => 'hello@employee-tracker-construction.test',
            'whatsapp' => '5500000239',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'MARR-0239',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EmployeeTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Employee Tracker Construction record 1 · Mateo Oliveira Marrowforge · Marrowforge'],
            [
                'job_code' => 'Employee Tracker Construction record 1 · Mateo Oliveira Marrowforge · Marrowforge',
                'site_name' => 'Mateo Oliveira Marrowforge',
                'percent_done' => 61,
                'quantity_count' => 61,
                'money_amount' => 4581.00,
                'renewal_on' => '2026-12-24'
            ]
        );
        EmployeeTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Employee Tracker Construction record 2 · Sofia Santos Marrowforge · Marrowforge'],
            [
                'job_code' => 'Employee Tracker Construction record 2 · Sofia Santos Marrowforge · Marrowforge',
                'site_name' => 'Sofia Santos Marrowforge',
                'percent_done' => 66,
                'quantity_count' => 66,
                'money_amount' => 4605.00,
                'renewal_on' => '2026-12-25'
            ]
        );
        EmployeeTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Employee Tracker Construction record 3 · Camila Oliveira Marrowforge · Marrowforge'],
            [
                'job_code' => 'Employee Tracker Construction record 3 · Camila Oliveira Marrowforge · Marrowforge',
                'site_name' => 'Camila Oliveira Marrowforge',
                'percent_done' => 71,
                'quantity_count' => 71,
                'money_amount' => 4629.00,
                'renewal_on' => '2026-12-26'
            ]
        );
        EmployeeTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Employee Tracker Construction record 4 · Andre Santos Marrowforge · Marrowforge'],
            [
                'job_code' => 'Employee Tracker Construction record 4 · Andre Santos Marrowforge · Marrowforge',
                'site_name' => 'Andre Santos Marrowforge',
                'percent_done' => 76,
                'quantity_count' => 76,
                'money_amount' => 4653.00,
                'renewal_on' => '2026-12-27'
            ]
        );
        EmployeeTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Construction party 1 · Lucia Oliveira Marrowforge · Marrowforge'],
            [
                'account_name' => 'Employee Tracker Construction party 1 · Lucia Oliveira Marrowforge · Marrowforge',
                'contact_name' => 'Lucia Oliveira Marrowforge',
                'city_name' => 'Lucia Oliveira Marrowforge',
                'handler_name' => 'Lucia Oliveira Marrowforge',
                'tax_amount' => 4592.00,
                'approved_flag' => true
            ]
        );
        EmployeeTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Construction party 2 · Diego Santos Marrowforge · Marrowforge'],
            [
                'account_name' => 'Employee Tracker Construction party 2 · Diego Santos Marrowforge · Marrowforge',
                'contact_name' => 'Diego Santos Marrowforge',
                'city_name' => 'Diego Santos Marrowforge',
                'handler_name' => 'Diego Santos Marrowforge',
                'tax_amount' => 4616.00,
                'approved_flag' => false
            ]
        );
        EmployeeTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Construction party 3 · Valentina Oliveira Marrowforge · Marrowforge'],
            [
                'account_name' => 'Employee Tracker Construction party 3 · Valentina Oliveira Marrowforge · Marrowforge',
                'contact_name' => 'Valentina Oliveira Marrowforge',
                'city_name' => 'Valentina Oliveira Marrowforge',
                'handler_name' => 'Valentina Oliveira Marrowforge',
                'tax_amount' => 4640.00,
                'approved_flag' => true
            ]
        );
        EmployeeTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Construction party 4 · Noah Santos Marrowforge · Marrowforge'],
            [
                'account_name' => 'Employee Tracker Construction party 4 · Noah Santos Marrowforge · Marrowforge',
                'contact_name' => 'Noah Santos Marrowforge',
                'city_name' => 'Noah Santos Marrowforge',
                'handler_name' => 'Noah Santos Marrowforge',
                'tax_amount' => 4664.00,
                'approved_flag' => false
            ]
        );
        EmployeeTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Construction cash 1 · Isabella Oliveira Marrowforge · Marrowforge'],
            [
                'payer_name' => 'Employee Tracker Construction cash 1 · Isabella Oliveira Marrowforge · Marrowforge',
                'net_amount' => 4603.00,
                'tax_amount' => 4603.00,
                'reference_code' => 'Sao Paulo Reference 1',
                'currency_code' => 'Sao Paulo Currency 1',
                'approved_flag' => true
            ]
        );
        EmployeeTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Construction cash 2 · Leo Santos Marrowforge · Marrowforge'],
            [
                'payer_name' => 'Employee Tracker Construction cash 2 · Leo Santos Marrowforge · Marrowforge',
                'net_amount' => 4627.00,
                'tax_amount' => 4627.00,
                'reference_code' => 'Sao Paulo Reference 2',
                'currency_code' => 'Sao Paulo Currency 2',
                'approved_flag' => false
            ]
        );
        EmployeeTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Construction cash 3 · Maya Oliveira Marrowforge · Marrowforge'],
            [
                'payer_name' => 'Employee Tracker Construction cash 3 · Maya Oliveira Marrowforge · Marrowforge',
                'net_amount' => 4651.00,
                'tax_amount' => 4651.00,
                'reference_code' => 'Sao Paulo Reference 3',
                'currency_code' => 'Sao Paulo Currency 3',
                'approved_flag' => true
            ]
        );
        EmployeeTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Construction cash 4 · Owen Santos Marrowforge · Marrowforge'],
            [
                'payer_name' => 'Employee Tracker Construction cash 4 · Owen Santos Marrowforge · Marrowforge',
                'net_amount' => 4675.00,
                'tax_amount' => 4675.00,
                'reference_code' => 'Sao Paulo Reference 4',
                'currency_code' => 'Sao Paulo Currency 4',
                'approved_flag' => false
            ]
        );
        EmployeeTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Construction crew 1 · Mateo Oliveira Marrowforge · Marrowforge'],
            [
                'role_title' => 'Employee Tracker Construction crew 1 · Mateo Oliveira Marrowforge · Marrowforge',
                'phone_no' => 'Sao Paulo Phone 1',
                'active_crew' => true,
                'skill_name' => 'Mateo Oliveira Marrowforge',
                'review_on' => '2026-12-24',
                'badge_code' => 'Sao Paulo Badge 1'
            ]
        );
        EmployeeTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Construction crew 2 · Sofia Santos Marrowforge · Marrowforge'],
            [
                'role_title' => 'Employee Tracker Construction crew 2 · Sofia Santos Marrowforge · Marrowforge',
                'phone_no' => 'Sao Paulo Phone 2',
                'active_crew' => false,
                'skill_name' => 'Sofia Santos Marrowforge',
                'review_on' => '2026-12-25',
                'badge_code' => 'Sao Paulo Badge 2'
            ]
        );
        EmployeeTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Construction crew 3 · Camila Oliveira Marrowforge · Marrowforge'],
            [
                'role_title' => 'Employee Tracker Construction crew 3 · Camila Oliveira Marrowforge · Marrowforge',
                'phone_no' => 'Sao Paulo Phone 3',
                'active_crew' => true,
                'skill_name' => 'Camila Oliveira Marrowforge',
                'review_on' => '2026-12-26',
                'badge_code' => 'Sao Paulo Badge 3'
            ]
        );
        EmployeeTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Construction crew 4 · Andre Santos Marrowforge · Marrowforge'],
            [
                'role_title' => 'Employee Tracker Construction crew 4 · Andre Santos Marrowforge · Marrowforge',
                'phone_no' => 'Sao Paulo Phone 4',
                'active_crew' => false,
                'skill_name' => 'Andre Santos Marrowforge',
                'review_on' => '2026-12-27',
                'badge_code' => 'Sao Paulo Badge 4'
            ]
        );
        EmployeeTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Construction supply 1 · Lucia Oliveira Marrowforge · Marrowforge'],
            [
                'item_name' => 'Employee Tracker Construction supply 1 · Lucia Oliveira Marrowforge · Marrowforge',
                'lead_days' => 61,
                'next_delivery' => '2026-12-24',
                'preferred' => true,
                'tax_number' => 'Sao Paulo Tax number 1',
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        EmployeeTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Construction supply 2 · Diego Santos Marrowforge · Marrowforge'],
            [
                'item_name' => 'Employee Tracker Construction supply 2 · Diego Santos Marrowforge · Marrowforge',
                'lead_days' => 66,
                'next_delivery' => '2026-12-25',
                'preferred' => false,
                'tax_number' => 'Sao Paulo Tax number 2',
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        EmployeeTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Construction supply 3 · Valentina Oliveira Marrowforge · Marrowforge'],
            [
                'item_name' => 'Employee Tracker Construction supply 3 · Valentina Oliveira Marrowforge · Marrowforge',
                'lead_days' => 71,
                'next_delivery' => '2026-12-26',
                'preferred' => true,
                'tax_number' => 'Sao Paulo Tax number 3',
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        EmployeeTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Construction supply 4 · Noah Santos Marrowforge · Marrowforge'],
            [
                'item_name' => 'Employee Tracker Construction supply 4 · Noah Santos Marrowforge · Marrowforge',
                'lead_days' => 76,
                'next_delivery' => '2026-12-27',
                'preferred' => false,
                'tax_number' => 'Sao Paulo Tax number 4',
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        EmployeeTrackerConstructionDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Employee Tracker Construction diary 1 · Isabella Oliveira Marrowforge · Marrowforge'],
            [
                'attachment_ref' => 'Employee Tracker Construction diary 1 · Isabella Oliveira Marrowforge · Marrowforge',
                'minutes_spent' => 61,
                'diary_note' => 'Employee Tracker Construction diary 1 · Isabella Oliveira Marrowforge · Marrowforge is a construction row for Marrowforge in Sao Paulo, Brazil. The amount on this row is 4636.00 BRL. It belongs on the Diary · Marrowforge book and is not reused by another application.',
                'happened_on' => '2026-12-24',
                'follow_up_on' => '2026-12-24',
                'severity' => 'info'
            ]
        );
        EmployeeTrackerConstructionDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Employee Tracker Construction diary 2 · Leo Santos Marrowforge · Marrowforge'],
            [
                'attachment_ref' => 'Employee Tracker Construction diary 2 · Leo Santos Marrowforge · Marrowforge',
                'minutes_spent' => 66,
                'diary_note' => 'Employee Tracker Construction diary 2 · Leo Santos Marrowforge · Marrowforge is a construction row for Marrowforge in Sao Paulo, Brazil. The amount on this row is 4660.00 BRL. It belongs on the Diary · Marrowforge book and is not reused by another application.',
                'happened_on' => '2026-12-25',
                'follow_up_on' => '2026-12-25',
                'severity' => 'watch'
            ]
        );
        EmployeeTrackerConstructionDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Employee Tracker Construction diary 3 · Maya Oliveira Marrowforge · Marrowforge'],
            [
                'attachment_ref' => 'Employee Tracker Construction diary 3 · Maya Oliveira Marrowforge · Marrowforge',
                'minutes_spent' => 71,
                'diary_note' => 'Employee Tracker Construction diary 3 · Maya Oliveira Marrowforge · Marrowforge is a construction row for Marrowforge in Sao Paulo, Brazil. The amount on this row is 4684.00 BRL. It belongs on the Diary · Marrowforge book and is not reused by another application.',
                'happened_on' => '2026-12-26',
                'follow_up_on' => '2026-12-26',
                'severity' => 'act'
            ]
        );
        EmployeeTrackerConstructionDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Employee Tracker Construction diary 4 · Owen Santos Marrowforge · Marrowforge'],
            [
                'attachment_ref' => 'Employee Tracker Construction diary 4 · Owen Santos Marrowforge · Marrowforge',
                'minutes_spent' => 76,
                'diary_note' => 'Employee Tracker Construction diary 4 · Owen Santos Marrowforge · Marrowforge is a construction row for Marrowforge in Sao Paulo, Brazil. The amount on this row is 4708.00 BRL. It belongs on the Diary · Marrowforge book and is not reused by another application.',
                'happened_on' => '2026-12-27',
                'follow_up_on' => '2026-12-27',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'employee-tracker-construction-open'],
            [
                'title' => 'How Marrowforge opens Employee Tracker Construction',
                'excerpt' => 'Marrowforge\'s Employee Tracker Construction is the construction record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Marrowforge in Sao Paulo runs Employee Tracker Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'employee-tracker-construction-monday'],
            [
                'title' => 'Employee Tracker Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Employee Tracker Construction, then Money · Marrowforge, then Diary · Marrowforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
