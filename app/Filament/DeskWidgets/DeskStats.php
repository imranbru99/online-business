<?php

namespace App\Filament\DeskWidgets;

use App\Models\OnlineBusinessRecord;
use App\Models\OnlineBusinessParty;
use App\Models\OnlineBusinessCash;
use App\Models\OnlineBusinessCrew;
use App\Models\OnlineBusinessSupply;
use App\Models\OnlineBusinessDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Online Business', (string) OnlineBusinessRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Online Business', (string) OnlineBusinessParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperwest', (string) OnlineBusinessCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) OnlineBusinessCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Online Business', (string) OnlineBusinessSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperwest', (string) OnlineBusinessDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
