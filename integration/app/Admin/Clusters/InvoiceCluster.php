<?php

namespace App\Admin\Clusters;

use App\Models\Invoice;
use Filament\Clusters\Cluster;

class InvoiceCluster extends Cluster
{
    protected static string|\BackedEnum|null $navigationIcon = 'ri-receipt-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-receipt-fill';

    public static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static ?string $navigationLabel = 'Invoices';

    public static function getNavigationBadge(): ?string
    {
        return Invoice::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getClusterBreadcrumb(): ?string
    {
        return __('Invoice');
    }

    public static function getNavigationLabel(): string
    {
        return __(parent::getNavigationLabel());
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        $group = parent::getNavigationGroup();

        return is_string($group) ? __($group) : $group;
    }
}
