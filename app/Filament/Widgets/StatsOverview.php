<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class StatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $pemasukan = Transaction::whereHas('category', function ($query) {
            $query->where('is_expense', false);
        })
        ->when($startDate, fn ($query) => $query->whereDate('date', '>=', $startDate))
        ->when($endDate, fn ($query) => $query->whereDate('date', '<=', $endDate))
        ->sum('amount');

        $pengeluaran = Transaction::whereHas('category', function ($query) {
            $query->where('is_expense', true);
        })
        ->when($startDate, fn ($query) => $query->whereDate('date', '>=', $startDate))
        ->when($endDate, fn ($query) => $query->whereDate('date', '<=', $endDate))
        ->sum('amount');
        $selisih = $pemasukan - $pengeluaran;
        return [
            Stat::make('Total Pemasukan', 'Rp ' . number_format($pemasukan, 0, ',', '.'))
            ->description('192.1k')
            ->descriptionIcon('heroicon-o-arrow-up-circle')
            ->color('success'),
            Stat::make('Total Pengeluaran', 'Rp ' . number_format($pengeluaran, 0, ',', '.'))
            ->description('21%')
            ->descriptionIcon('heroicon-o-arrow-down-circle')
            ->color('danger'),
            Stat::make('Selisih', 'Rp ' . number_format($selisih, 0, ',', '.'))  
            ->description($selisih >= 0 ? 'Pemasukan lebih besar' : 'Pengeluaran lebih besar')
            ->color($selisih >= 0 ? 'success' : 'danger')
            ->descriptionIcon($selisih >= 0 ? 'heroicon-o-arrow-up-circle' : 'heroicon-o-arrow-down-circle'),
        ];
    }
}
