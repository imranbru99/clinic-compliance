<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicComplianceRecord;
use App\Models\ClinicComplianceParty;
use App\Models\ClinicComplianceCash;
use App\Models\ClinicComplianceCrew;
use App\Models\ClinicComplianceSupply;
use App\Models\ClinicComplianceDiary;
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
                'name' => 'Yarrowyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000300',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-compliance.test'],
            [
                'name' => 'Omar Saleh Yarrowyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000003001',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-compliance.test'],
            [
                'name' => 'Layla Mansour Yarrowyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000003002',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowyard',
            'legal_name' => 'Yarrowyard Clinic Compliance',
            'tagline' => 'Clinic Compliance in Istanbul',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '400 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000300',
            'company_email' => 'hello@clinic-compliance.test',
            'whatsapp' => '9000000300',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'YARR-0300',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Clinic Compliance record 1 · Omar Saleh Yarrowyard · Yarrowyard'],
            [
                'control_name' => 'Clinic Compliance record 1 · Omar Saleh Yarrowyard · Yarrowyard',
                'rule_ref' => 'Istanbul Rule reference 1',
                'next_due' => '2026-12-04',
                'finding_count' => 32,
                'clinician_name' => 'Omar Saleh Yarrowyard',
                'money_amount' => 940.00
            ]
        );
        ClinicComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Clinic Compliance record 2 · Layla Mansour Yarrowyard · Yarrowyard'],
            [
                'control_name' => 'Clinic Compliance record 2 · Layla Mansour Yarrowyard · Yarrowyard',
                'rule_ref' => 'Istanbul Rule reference 2',
                'next_due' => '2026-12-05',
                'finding_count' => 37,
                'clinician_name' => 'Layla Mansour Yarrowyard',
                'money_amount' => 964.00
            ]
        );
        ClinicComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Clinic Compliance record 3 · Hassan Saleh Yarrowyard · Yarrowyard'],
            [
                'control_name' => 'Clinic Compliance record 3 · Hassan Saleh Yarrowyard · Yarrowyard',
                'rule_ref' => 'Istanbul Rule reference 3',
                'next_due' => '2026-12-06',
                'finding_count' => 42,
                'clinician_name' => 'Hassan Saleh Yarrowyard',
                'money_amount' => 988.00
            ]
        );
        ClinicComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Clinic Compliance record 4 · Yara Mansour Yarrowyard · Yarrowyard'],
            [
                'control_name' => 'Clinic Compliance record 4 · Yara Mansour Yarrowyard · Yarrowyard',
                'rule_ref' => 'Istanbul Rule reference 4',
                'next_due' => '2026-12-07',
                'finding_count' => 47,
                'clinician_name' => 'Yara Mansour Yarrowyard',
                'money_amount' => 1012.00
            ]
        );
        ClinicComplianceParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Compliance party 1 · Karim Saleh Yarrowyard · Yarrowyard'],
            [
                'patient_name' => 'Clinic Compliance party 1 · Karim Saleh Yarrowyard · Yarrowyard',
                'chart_no' => 'Istanbul Chart 1',
                'visit_count' => 32,
                'balance_due' => 951.00,
                'account_note' => 'Clinic Compliance party 1 · Karim Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 951.00 TRY. It belongs on the Accounts · Clinic Compliance book and is not reused by another application.',
                'handler_name' => 'Karim Saleh Yarrowyard'
            ]
        );
        ClinicComplianceParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Compliance party 2 · Hiba Mansour Yarrowyard · Yarrowyard'],
            [
                'patient_name' => 'Clinic Compliance party 2 · Hiba Mansour Yarrowyard · Yarrowyard',
                'chart_no' => 'Istanbul Chart 2',
                'visit_count' => 37,
                'balance_due' => 975.00,
                'account_note' => 'Clinic Compliance party 2 · Hiba Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 975.00 TRY. It belongs on the Accounts · Clinic Compliance book and is not reused by another application.',
                'handler_name' => 'Hiba Mansour Yarrowyard'
            ]
        );
        ClinicComplianceParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Compliance party 3 · Samir Saleh Yarrowyard · Yarrowyard'],
            [
                'patient_name' => 'Clinic Compliance party 3 · Samir Saleh Yarrowyard · Yarrowyard',
                'chart_no' => 'Istanbul Chart 3',
                'visit_count' => 42,
                'balance_due' => 999.00,
                'account_note' => 'Clinic Compliance party 3 · Samir Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 999.00 TRY. It belongs on the Accounts · Clinic Compliance book and is not reused by another application.',
                'handler_name' => 'Samir Saleh Yarrowyard'
            ]
        );
        ClinicComplianceParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Compliance party 4 · Dina Mansour Yarrowyard · Yarrowyard'],
            [
                'patient_name' => 'Clinic Compliance party 4 · Dina Mansour Yarrowyard · Yarrowyard',
                'chart_no' => 'Istanbul Chart 4',
                'visit_count' => 47,
                'balance_due' => 1023.00,
                'account_note' => 'Clinic Compliance party 4 · Dina Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1023.00 TRY. It belongs on the Accounts · Clinic Compliance book and is not reused by another application.',
                'handler_name' => 'Dina Mansour Yarrowyard'
            ]
        );
        ClinicComplianceCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Compliance cash 1 · Rashid Saleh Yarrowyard · Yarrowyard'],
            [
                'reference_code' => 'Clinic Compliance cash 1 · Rashid Saleh Yarrowyard · Yarrowyard',
                'receipt_sent' => true,
                'late_fee' => 962.00,
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'paid_amount' => 962.00
            ]
        );
        ClinicComplianceCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Compliance cash 2 · Salma Mansour Yarrowyard · Yarrowyard'],
            [
                'reference_code' => 'Clinic Compliance cash 2 · Salma Mansour Yarrowyard · Yarrowyard',
                'receipt_sent' => false,
                'late_fee' => 986.00,
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'paid_amount' => 986.00
            ]
        );
        ClinicComplianceCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Compliance cash 3 · Farid Saleh Yarrowyard · Yarrowyard'],
            [
                'reference_code' => 'Clinic Compliance cash 3 · Farid Saleh Yarrowyard · Yarrowyard',
                'receipt_sent' => true,
                'late_fee' => 1010.00,
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'paid_amount' => 1010.00
            ]
        );
        ClinicComplianceCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Compliance cash 4 · Amira Mansour Yarrowyard · Yarrowyard'],
            [
                'reference_code' => 'Clinic Compliance cash 4 · Amira Mansour Yarrowyard · Yarrowyard',
                'receipt_sent' => false,
                'late_fee' => 1034.00,
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'paid_amount' => 1034.00
            ]
        );
        ClinicComplianceCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Compliance crew 1 · Omar Saleh Yarrowyard · Yarrowyard'],
            [
                'skill_name' => 'Clinic Compliance crew 1 · Omar Saleh Yarrowyard · Yarrowyard',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 1',
                'emergency_name' => 'Omar Saleh Yarrowyard',
                'shift_name' => 'open',
                'hourly_rate' => 973.00
            ]
        );
        ClinicComplianceCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Compliance crew 2 · Layla Mansour Yarrowyard · Yarrowyard'],
            [
                'skill_name' => 'Clinic Compliance crew 2 · Layla Mansour Yarrowyard · Yarrowyard',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 2',
                'emergency_name' => 'Layla Mansour Yarrowyard',
                'shift_name' => 'mid',
                'hourly_rate' => 997.00
            ]
        );
        ClinicComplianceCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Compliance crew 3 · Hassan Saleh Yarrowyard · Yarrowyard'],
            [
                'skill_name' => 'Clinic Compliance crew 3 · Hassan Saleh Yarrowyard · Yarrowyard',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 3',
                'emergency_name' => 'Hassan Saleh Yarrowyard',
                'shift_name' => 'close',
                'hourly_rate' => 1021.00
            ]
        );
        ClinicComplianceCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Compliance crew 4 · Yara Mansour Yarrowyard · Yarrowyard'],
            [
                'skill_name' => 'Clinic Compliance crew 4 · Yara Mansour Yarrowyard · Yarrowyard',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 4',
                'emergency_name' => 'Yara Mansour Yarrowyard',
                'shift_name' => 'night',
                'hourly_rate' => 1045.00
            ]
        );
        ClinicComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Compliance supply 1 · Karim Saleh Yarrowyard · Yarrowyard'],
            [
                'sku_code' => 'Clinic Compliance supply 1 · Karim Saleh Yarrowyard · Yarrowyard',
                'last_cost' => 984.00,
                'lead_days' => 32,
                'contract_until' => '2026-12-04',
                'supply_note' => 'Clinic Compliance supply 1 · Karim Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 984.00 TRY. It belongs on the Suppliers · Clinic Compliance book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 1'
            ]
        );
        ClinicComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Compliance supply 2 · Hiba Mansour Yarrowyard · Yarrowyard'],
            [
                'sku_code' => 'Clinic Compliance supply 2 · Hiba Mansour Yarrowyard · Yarrowyard',
                'last_cost' => 1008.00,
                'lead_days' => 37,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Clinic Compliance supply 2 · Hiba Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1008.00 TRY. It belongs on the Suppliers · Clinic Compliance book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 2'
            ]
        );
        ClinicComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Compliance supply 3 · Samir Saleh Yarrowyard · Yarrowyard'],
            [
                'sku_code' => 'Clinic Compliance supply 3 · Samir Saleh Yarrowyard · Yarrowyard',
                'last_cost' => 1032.00,
                'lead_days' => 42,
                'contract_until' => '2026-12-06',
                'supply_note' => 'Clinic Compliance supply 3 · Samir Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1032.00 TRY. It belongs on the Suppliers · Clinic Compliance book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 3'
            ]
        );
        ClinicComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Compliance supply 4 · Dina Mansour Yarrowyard · Yarrowyard'],
            [
                'sku_code' => 'Clinic Compliance supply 4 · Dina Mansour Yarrowyard · Yarrowyard',
                'last_cost' => 1056.00,
                'lead_days' => 47,
                'contract_until' => '2026-12-07',
                'supply_note' => 'Clinic Compliance supply 4 · Dina Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1056.00 TRY. It belongs on the Suppliers · Clinic Compliance book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 4'
            ]
        );
        ClinicComplianceDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Compliance diary 1 · Rashid Saleh Yarrowyard · Yarrowyard'],
            [
                'location_name' => 'Clinic Compliance diary 1 · Rashid Saleh Yarrowyard · Yarrowyard',
                'entry_body' => 'Clinic Compliance diary 1 · Rashid Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 995.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'witness_name' => 'Rashid Saleh Yarrowyard',
                'public_flag' => true,
                'diary_note' => 'Clinic Compliance diary 1 · Rashid Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 995.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'happened_at' => '2026-12-04 08:15:00'
            ]
        );
        ClinicComplianceDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Compliance diary 2 · Salma Mansour Yarrowyard · Yarrowyard'],
            [
                'location_name' => 'Clinic Compliance diary 2 · Salma Mansour Yarrowyard · Yarrowyard',
                'entry_body' => 'Clinic Compliance diary 2 · Salma Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1019.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'witness_name' => 'Salma Mansour Yarrowyard',
                'public_flag' => false,
                'diary_note' => 'Clinic Compliance diary 2 · Salma Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1019.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'happened_at' => '2026-12-05 09:15:00'
            ]
        );
        ClinicComplianceDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Compliance diary 3 · Farid Saleh Yarrowyard · Yarrowyard'],
            [
                'location_name' => 'Clinic Compliance diary 3 · Farid Saleh Yarrowyard · Yarrowyard',
                'entry_body' => 'Clinic Compliance diary 3 · Farid Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1043.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'witness_name' => 'Farid Saleh Yarrowyard',
                'public_flag' => true,
                'diary_note' => 'Clinic Compliance diary 3 · Farid Saleh Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1043.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'happened_at' => '2026-12-06 10:15:00'
            ]
        );
        ClinicComplianceDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Compliance diary 4 · Amira Mansour Yarrowyard · Yarrowyard'],
            [
                'location_name' => 'Clinic Compliance diary 4 · Amira Mansour Yarrowyard · Yarrowyard',
                'entry_body' => 'Clinic Compliance diary 4 · Amira Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1067.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'witness_name' => 'Amira Mansour Yarrowyard',
                'public_flag' => false,
                'diary_note' => 'Clinic Compliance diary 4 · Amira Mansour Yarrowyard · Yarrowyard is a healthcare row for Yarrowyard in Istanbul, Turkey. The amount on this row is 1067.00 TRY. It belongs on the Diary · Yarrowyard book and is not reused by another application.',
                'happened_at' => '2026-12-07 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-compliance-open'],
            [
                'title' => 'How Yarrowyard opens Clinic Compliance',
                'excerpt' => 'Clinic Compliance at Yarrowyard is how a Istanbul clinic opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Yarrowyard in Istanbul runs Clinic Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-compliance-monday'],
            [
                'title' => 'Clinic Compliance Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Compliance, then Money · Yarrowyard, then Diary · Yarrowyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
