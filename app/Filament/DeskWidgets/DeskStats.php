<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleFormBuilderRecord;
use App\Models\WholesaleFormBuilderParty;
use App\Models\WholesaleFormBuilderCash;
use App\Models\WholesaleFormBuilderCrew;
use App\Models\WholesaleFormBuilderSupply;
use App\Models\WholesaleFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Form Builder', (string) WholesaleFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Form Builder', (string) WholesaleFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Atlasdock', (string) WholesaleFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) WholesaleFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Form Builder', (string) WholesaleFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Atlasdock', (string) WholesaleFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
