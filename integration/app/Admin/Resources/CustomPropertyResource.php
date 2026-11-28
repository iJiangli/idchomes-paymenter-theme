<?php

namespace App\Admin\Resources;

use App\Admin\Resources\CustomPropertyResource\Pages\CreateCustomProperty;
use App\Admin\Resources\CustomPropertyResource\Pages\EditCustomProperty;
use App\Admin\Resources\CustomPropertyResource\Pages\ListCustomProperty;
use App\Models\CustomProperty;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get as FormGet;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class CustomPropertyResource extends Resource
{
    protected static ?string $model = CustomProperty::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static string|\BackedEnum|null $navigationIcon = 'ri-list-settings-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-list-settings-fill';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label(__('Name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('key')->label(__('Key'))->required(),
                Select::make('model')->label(__('Applies To'))->options([
                    'App\Models\User' => __('User'),
                ])->required(),
                Select::make('type')->label(__('Type'))->options([
                    'string' => __('Short Text'),
                    'text' => __('Long Text'),
                    'number' => __('Number'),
                    'select' => __('Select'),
                    'checkbox' => __('Checkbox'),
                    'radio' => __('Radio'),
                    'date' => __('Date'),
                ])
                    ->required()
                    ->live(),
                Textarea::make('description')->label(__('Description'))->nullable()->columnSpanFull()->rows(2),
                TagsInput::make('allowed_values')->label(__('Allowed Values'))
                    ->visible(fn (FormGet $get) => in_array($get('type'), ['select', 'radio']))
                    ->nullable(),
                TextInput::make('validation')->label(__('Validation Rules'))->nullable(),

                Section::make()
                    ->columns([
                        'sm' => 1,
                        'md' => 3,
                    ])
                    ->schema([
                        Toggle::make('non_editable')->label(__('Read Only'))->default(false),
                        Toggle::make('required')->label(__('Required'))->default(false),
                        Toggle::make('show_on_invoice')->label(__('Show on Invoice'))->default(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('Property'))
                    ->description(fn (CustomProperty $record): string => mb_strimwidth(($record->description ?? ''),
                        0,
                        75,
                        '...'
                    )),
                TextColumn::make('key')->label(__('Key')),
                TextColumn::make('type')->label(__('Type'))->formatStateUsing(fn ($state) => __((string) str($state)->title())),
                ToggleColumn::make('non_editable')->label(__('Read Only'))
                    ->disabled(fn (): bool => Gate::denies('has-permission', 'admin.custom_properties.update')),
                ToggleColumn::make('required')->label(__('Required'))
                    ->disabled(fn (): bool => Gate::denies('has-permission', 'admin.custom_properties.update')),
                ToggleColumn::make('show_on_invoice')->label(__('Show on Invoice'))
                    ->disabled(fn (): bool => Gate::denies('has-permission', 'admin.custom_properties.update')),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])->defaultGroup('model');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomProperty::route('/'),
            'create' => CreateCustomProperty::route('/create'),
            'edit' => EditCustomProperty::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('Custom Property');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Custom Properties');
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
