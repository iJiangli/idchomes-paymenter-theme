<?php

namespace App\Admin\Resources\Audits\Tables;

use App\Admin\Resources\CategoryResource;
use App\Admin\Resources\InvoiceResource;
use App\Admin\Resources\OrderResource;
use App\Admin\Resources\ProductResource;
use App\Admin\Resources\ServiceResource;
use App\Admin\Resources\TaxRateResource;
use App\Admin\Resources\TicketResource;
use App\Admin\Resources\UserResource;
use App\Models\Audit;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditsTable
{
    const TYPE_TO_RESOURCE = [
        'User' => UserResource::class,
        'Product' => ProductResource::class,
        'Order' => OrderResource::class,
        'Invoice' => InvoiceResource::class,
        'Category' => CategoryResource::class,
        'Service' => ServiceResource::class,
        'TaxRate' => TaxRateResource::class,
        'Ticket' => TicketResource::class,
    ];

    public static function eventLabel(Audit $record): string
    {
        $type = class_basename($record->auditable_type);
        $label = $type === 'ApiKey' ? 'API Key' : \Illuminate\Support\Str::headline($type);

        return __(':event - :type (:id)', [
            'event' => __(ucfirst($record->event)),
            'type' => __($label),
            'id' => $record->auditable_id,
        ]);
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')->label(__('Operator'))
                    ->url(fn (Audit $record): string => $record->user_id ? UserResource::getUrl('edit', [$record->user_id]) : '')
                    ->formatStateUsing(fn (Audit $record): string => $record->user ? $record->user->name : 'User #' . $record->user_id)
                    ->placeholder(__('System'))
                    ->sortable(),
                TextColumn::make('event')->label(__('Audit Event'))
                    ->formatStateUsing(fn (Audit $record): string => self::eventLabel($record))
                    ->url(function (Audit $record) {
                        if ($record->event != 'deleted' && isset(self::TYPE_TO_RESOURCE[class_basename($record->auditable_type)])) {
                            return self::TYPE_TO_RESOURCE[class_basename($record->auditable_type)]::getUrl('edit', [$record->auditable_id]);
                        }
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $query) use ($search) {
                            $query->where('event', 'like', "%{$search}%")
                                ->orWhere('auditable_type', 'like', "%{$search}%")
                                ->orWhere('auditable_id', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('ip_address')->label(__('IP Address'))
                    ->searchable(),
                TextColumn::make('user_agent')->label(__('User Agent'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('created_at')->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->label(__('Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort(function (Builder $query) {
                return $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
            })
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
