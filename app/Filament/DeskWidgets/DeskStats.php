<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocumentManagerLegalRecord;
use App\Models\DocumentManagerLegalParty;
use App\Models\DocumentManagerLegalCash;
use App\Models\DocumentManagerLegalCrew;
use App\Models\DocumentManagerLegalSupply;
use App\Models\DocumentManagerLegalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Document Manager Legal', (string) DocumentManagerLegalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Document Manager Legal', (string) DocumentManagerLegalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedargate', (string) DocumentManagerLegalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) DocumentManagerLegalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Document Manager Legal', (string) DocumentManagerLegalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedargate', (string) DocumentManagerLegalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
