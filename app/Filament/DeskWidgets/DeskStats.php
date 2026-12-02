<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantOrderManagerRecord;
use App\Models\RestaurantOrderManagerParty;
use App\Models\RestaurantOrderManagerCash;
use App\Models\RestaurantOrderManagerCrew;
use App\Models\RestaurantOrderManagerSupply;
use App\Models\RestaurantOrderManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Order Manager', (string) RestaurantOrderManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Order Manager', (string) RestaurantOrderManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmworks', (string) RestaurantOrderManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) RestaurantOrderManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Order Manager', (string) RestaurantOrderManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmworks', (string) RestaurantOrderManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
