<?php

namespace App\Filament\DeskWidgets;

use App\Models\SoilTrackerRecord;
use App\Models\SoilTrackerParty;
use App\Models\SoilTrackerCash;
use App\Models\SoilTrackerCrew;
use App\Models\SoilTrackerSupply;
use App\Models\SoilTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Soil Tracker', (string) SoilTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Soil Tracker', (string) SoilTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberpost', (string) SoilTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) SoilTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Soil Tracker', (string) SoilTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberpost', (string) SoilTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
