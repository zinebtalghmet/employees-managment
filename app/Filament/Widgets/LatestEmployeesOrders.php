<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use App\Models\Employee;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestEmployeesOrders extends BaseWidget
{
    protected static ?int $sort = 3;
    // protected int | string |array $columnSpan ='full';
    public function table(Table $table): Table
    {
        return $table
            ->query(Employee::query())
            ->defaultSort('created_at', 'DESC')
            ->columns([
               TextColumn::make('first_name'),
               TextColumn::make('last_name'),
               TextColumn::make('department.name'),

            ]);
    }
}
