<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicComplianceRecord;
use App\Models\ClinicComplianceParty;
use App\Models\ClinicComplianceCash;
use App\Models\ClinicComplianceCrew;
use App\Models\ClinicComplianceSupply;
use App\Models\ClinicComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Compliance', (string) ClinicComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Compliance', (string) ClinicComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowyard', (string) ClinicComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) ClinicComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Compliance', (string) ClinicComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowyard', (string) ClinicComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
