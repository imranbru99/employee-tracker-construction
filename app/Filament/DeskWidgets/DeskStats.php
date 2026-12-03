<?php

namespace App\Filament\DeskWidgets;

use App\Models\EmployeeTrackerConstructionRecord;
use App\Models\EmployeeTrackerConstructionParty;
use App\Models\EmployeeTrackerConstructionCash;
use App\Models\EmployeeTrackerConstructionCrew;
use App\Models\EmployeeTrackerConstructionSupply;
use App\Models\EmployeeTrackerConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Employee Tracker Construction', (string) EmployeeTrackerConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Employee Tracker Construction', (string) EmployeeTrackerConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowforge', (string) EmployeeTrackerConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) EmployeeTrackerConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Employee Tracker Construction', (string) EmployeeTrackerConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowforge', (string) EmployeeTrackerConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
