<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionControlPanelRecord;
use App\Models\ConstructionControlPanelParty;
use App\Models\ConstructionControlPanelCash;
use App\Models\ConstructionControlPanelCrew;
use App\Models\ConstructionControlPanelSupply;
use App\Models\ConstructionControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Control Panel', (string) ConstructionControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Control Panel', (string) ConstructionControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietyard', (string) ConstructionControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) ConstructionControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Control Panel', (string) ConstructionControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietyard', (string) ConstructionControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
