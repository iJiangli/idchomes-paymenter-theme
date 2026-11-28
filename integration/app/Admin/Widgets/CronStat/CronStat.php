<?php

namespace App\Admin\Widgets\CronStat;

use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CronStat extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    public function getColumns(): int|array
    {
        return 2;
    }

    protected function getStats(): array
    {
        $date = $this->pageFilters['date'] ?? now()->toDateString();

        $dateLabel = Carbon::parse($date)->format(app()->isLocale('zh-Jiang') ? 'Y年n月j日' : 'M j, Y');

        return [
            Stat::make(__('Invoices Created'), \App\Models\CronStat::where('key', 'invoices_created')->where('date', $date)->sum('value'))
                ->description(__('Total renewal invoices created on :date', ['date' => $dateLabel])),
            Stat::make(__('Services Suspended'), \App\Models\CronStat::where('key', 'services_suspended')->where('date', $date)->sum('value'))
                ->description(__('Total overdue services suspended on :date', ['date' => $dateLabel])),
            Stat::make(__('Services Terminated'), \App\Models\CronStat::where('key', 'services_terminated')->where('date', $date)->sum('value'))
                ->description(__('Total overdue services terminated on :date', ['date' => $dateLabel])),
            Stat::make(__('Tickets Closed'), \App\Models\CronStat::where('key', 'tickets_closed')->where('date', $date)->sum('value'))
                ->description(__('Total inactive tickets closed on :date', ['date' => $dateLabel])),
            Stat::make(__('Invoices Charged'), \App\Models\CronStat::where('key', 'invoice_charged')->where('date', $date)->sum('value'))
                ->description(__('Total invoices charged on :date', ['date' => $dateLabel])),
        ];
    }
}
