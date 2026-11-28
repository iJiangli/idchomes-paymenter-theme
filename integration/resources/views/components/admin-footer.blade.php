<div class="ring-1 ring-gray-950/5 dark:ring-white/10">
</div>

<span class="text-xs text-gray-400 mt-auto">
    Powered by <a href="https://paymenter.org" target="_blank" class="text-gray-400">Paymenter &copy;
        {{ date('Y') }}</a>
</span>

@if(config('settings.theme') === 'idchomes')
    @php
        $idcThemeTab = 'theme';
        foreach (\App\Classes\Settings::settings() as $group => $items) {
            foreach ($items as $item) {
                if (($item['name'] ?? null) === 'theme') $idcThemeTab = \Illuminate\Support\Str::slug(\Illuminate\Support\Str::transliterate(__(ucwords(str_replace('-', ' ', $group))), strict: true));
            }
        }
        $idcThemeUrl = \App\Admin\Pages\Settings::getUrl(['tab' => $idcThemeTab.'::data::tab']);
    @endphp
    <a href="{{ $idcThemeUrl }}" class="idc-admin-theme-link" aria-label="{{ __('idcadmin.theme_settings') }}">
        <x-ri-palette-line style="width:18px;height:18px;flex-shrink:0" />
        <span>{{ __('idcadmin.theme') }}: <strong>IDCHOMES</strong></span>
        <x-ri-arrow-right-up-line style="width:16px;height:16px;margin-left:auto" />
    </a>
    <style>
      .idc-admin-theme-link{display:flex;align-items:center;gap:8px;padding:9px 10px;margin-top:8px;border-radius:8px;color:#4b5563;font-size:13px;text-decoration:none;transition:background .15s,color .15s}
      .idc-admin-theme-link:hover,.idc-admin-theme-link:focus-visible{background:#e8f6ee;color:#15803d}
      .dark .idc-admin-theme-link{color:#d1d5db}.dark .idc-admin-theme-link:hover,.dark .idc-admin-theme-link:focus-visible{background:#173b2a;color:#86efac}
    </style>
@endif


<ul class="fi-sidebar-nav-groups -mx-2 flex flex-col gap-y-7">
    <li class="fi-sidebar-group flex flex-col gap-y-1">
        <ul class="fi-sidebar-group-items flex flex-col gap-y-1">
            <li class="fi-sidebar-item">
                <a href="https://github.com/sponsors/Paymenter" target="_blank" class="fi-sidebar-item-button relative flex items-center justify-center gap-x-3 rounded-lg px-2 py-2 outline-none transition duration-75 hover:bg-gray-100 focus-visible:bg-gray-100 dark:hover:bg-white/5 dark:focus-visible:bg-white/5">
                    <x-ri-service-fill class="fi-sidebar-item-icon h-6 w-6 sponsor" />
                    <span class="fi-sidebar-item-label flex-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                        Sponsor
                    </span>
                </a>
            </li>
            <li class="fi-sidebar-item">
                <a href="https://github.com/Paymenter/Paymenter" target="_blank" class="fi-sidebar-item-button relative flex items-center justify-center gap-x-3 rounded-lg px-2 py-2 outline-none transition duration-75 hover:bg-gray-100 focus-visible:bg-gray-100 dark:hover:bg-white/5 dark:focus-visible:bg-white/5">
                    <x-ri-star-fill class="fi-sidebar-item-icon h-6 w-6 star-git" />
                    <span class="fi-sidebar-item-label flex-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                        Star us on GitHub
                    </span>
                </a>
            </li>
            <li class="fi-sidebar-item">
                <a href="https://paymenter.org/docs/getting-started/introduction" target="_blank" class="fi-sidebar-item-button relative flex items-center justify-center gap-x-3 rounded-lg px-2 py-2 outline-none transition duration-75 hover:bg-gray-100 focus-visible:bg-gray-100 dark:hover:bg-white/5 dark:focus-visible:bg-white/5">
                    <x-ri-book-2-line class="fi-sidebar-item-icon h-6 w-6 text-gray-400 dark:text-gray-500" />
                    <span class="fi-sidebar-item-label flex-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                        Documentation
                    </span>
                </a>
            </li>
        </ul>
    </li>
</ul>

<style>
    .btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
    }

    .btn svg {
        width: 20px;
        height: 20px;
        margin-right: 8px;
    }

    .sponsor {
        fill: #DB61A2;
    }

    .star-git {
        fill: #E3B341;
    }
</style>
