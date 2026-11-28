<?php

namespace App\Admin\Pages;

use App\Classes\FilamentInput;
use App\Classes\Settings as ClassesSettings;
use App\Models\Setting;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?string $title = 'Settings';

    protected static string|\BackedEnum|null $navigationIcon = 'ri-settings-3-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-settings-3-fill';

    protected string $view = 'admin.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting_values = [];
        foreach (ClassesSettings::settings() as $group => $settings) {
            foreach ($settings as $setting) {
                $setting_values[$setting['name']] = config("settings.{$setting['name']}", $setting['default'] ?? null);
            }
        }

        $this->form->fill($setting_values);
    }

    public function form(Schema $schema): Schema
    {
        $tabs = [];

        foreach (ClassesSettings::settings() as $key => $categories) {
            $tab = Tab::make($key)
                ->label(__(ucwords(str_replace('-', ' ', $key))))
                ->schema(function () use ($categories) {
                    $inputs = [];
                    foreach ($categories as $setting) {
                        foreach (['label', 'description'] as $field) {
                            if (is_string($setting[$field] ?? null)) {
                                $setting[$field] = __($setting[$field]);
                            }
                        }
                        if (str_starts_with($setting['name'] ?? '', 'theme_idchomes_') && is_array($setting['options'] ?? null)) {
                            $setting['options'] = array_map(fn ($label) => is_string($label) ? __($label) : $label, $setting['options']);
                        }
                        $input = FilamentInput::convert($setting);
                        if (str_starts_with($setting['name'] ?? '', 'theme_idchomes_brand_')) {
                            $input->image()->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                                ->maxSize(2048)->directory('themes/idchomes/brand')->preserveFilenames(false)->imagePreviewHeight('100');
                        }
                        $inputs[] = $input;
                    }

                    return $inputs;
                });

            $tabs[] = $tab;
        }

        return $schema
            ->components([
                Form::make([
                    Tabs::make('Tabs')
                        ->tabs($tabs)
                        ->persistTabInQueryString(),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('reset_idcbrand')
                                ->label(__('idcbrand.reset'))
                                ->visible(fn () => config('settings.theme') === 'idchomes')
                                ->requiresConfirmation()
                                ->modalDescription(__('idcbrand.reset_help'))
                                ->action(function () {
                                    Gate::authorize('has-permission', 'admin.settings.update');
                                    $values = [];
                                    foreach (require base_path('themes/idchomes/brand-settings.php') as $definition) {
                                        $key = 'theme_idchomes_' . $definition['name'];
                                        $value = $definition['name'] === 'color_preset' ? 'classic' : ($definition['default'] ?? null);
                                        Setting::updateOrCreate(['key' => $key, 'settingable_type' => null], ['value' => $value, 'type' => 'string', 'encrypted' => false]);
                                        $values[$key] = $value;
                                    }
                                    \App\Providers\SettingsProvider::flushCache();
                                    $this->form->fill(array_replace($this->data ?? [], $values));
                                    Notification::make()->title(__('Saved successfully!'))->success()->send();
                                }),
                            Action::make('save')
                                ->label(__('Save'))
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        Gate::authorize('has-permission', 'admin.settings.update');

        $data = $this->form->getState();

        $settings = Setting::where('settingable_type', null)
            ->whereIn('key', array_keys($data))
            ->get()
            ->keyBy('key');

        foreach ($data as $key => $value) {
            // Get only the settings that have changed
            $avSetting = (object) collect(ClassesSettings::settings())->flatten(1)->firstWhere('name', $key);
            $avSetting->value = $settings[$key]->value ?? $avSetting->default ?? null;

            if ($value !== $avSetting->value || (($avSetting->database_type ?? 'string') === 'boolean' && (bool) $value !== (bool) $avSetting->value)) {
                if ($setting = $settings[$key] ?? null) {
                    $setting->update([
                        'value' => $value,
                        'type' => $avSetting->database_type ?? 'string',
                        'encrypted' => $avSetting->encrypted ?? false,
                    ]);
                } else {
                    Setting::create([
                        'key' => $key,
                        'value' => $value,
                        'settingable_type' => null,
                        'type' => $avSetting->database_type ?? 'string',
                        'encrypted' => $avSetting->encrypted ?? false,
                    ]);
                }
            }
        }

        Notification::make()
            ->title(__('Saved successfully!'))
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        /** @var User */
        $user = auth()->user();

        return $user && $user->hasPermission('admin.settings.view');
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

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        $title = parent::getTitle();

        return is_string($title) ? __($title) : $title;
    }
}
