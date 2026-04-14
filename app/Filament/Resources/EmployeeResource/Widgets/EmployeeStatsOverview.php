<?php

namespace App\Filament\Resources\EmployeeResource\Widgets;

use App\Models\State;
use App\Models\Country;
use App\Models\Employee;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class EmployeeStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $countries =Country::where('country_code','UK')->withCount('employees')->first();
        $stats = [];
        $stats[] = Stat::make('All Employees', Employee::count());
       
        
        optional($countries)->each(function ($country) use (&$stats) {
            // Add a stat for each country
            $stats[] = Stat::make($country->name . ' Employees', $country->employees_count);
        });
    
        $stats[] = Stat::make('All Employees', optional(Employee::count())->getValue() ?? 0);

        return $stats;
        // return [
        //     State::make('All Employees', Employee::all()->count()),
        //     State::make($uk->name. ' Employees',$uk->employees_count),
        //     State::make($us->name. ' Employees',$us->employees_count),
        // ];
    }
}
