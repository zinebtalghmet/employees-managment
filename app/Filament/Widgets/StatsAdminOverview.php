<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsAdminOverview extends BaseWidget
{
    protected static ?int $sort =1;
    public function getStats(): array
    {
        return [
            Stat::make('Users', User::query()->count())
            ->description('All users from database')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->color('success')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ,
        Stat::make('Employees ', Employee::query()->count() )
        ->description('All employees from database')
        ->descriptionIcon('heroicon-m-arrow-trending-down')
            ->color('danger'),
        Stat::make('Departments',  Department::query()->count())
        ->description('All departments from database')
        ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->color('success'),
        ];
    }
}
