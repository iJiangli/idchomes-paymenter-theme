<div class="idc-shell-nav" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen=false">
<style>
.idc-shell-nav .idc-nav-group > span::after { content: ""; width: 0; height: 0; margin-inline-start: 6px; border-inline: 4px solid transparent; border-top: 4px solid #a8aebb; }
.idc-mode { display:inline-flex; position:relative; align-items:center; padding:2px; border-radius:999px; background:#e9eeec; color:#52655d; vertical-align:middle; }
.idc-mode button { position:relative; width:26px; height:24px; font-size:15px; line-height:24px; cursor:pointer; }
.idc-mode button[aria-pressed=true] { color:#146c46; }
.idc-mode-thumb { position:absolute; inset-block:2px; left:2px; width:26px; border-radius:999px; background:#fff; box-shadow:0 1px 4px #0002; transition:transform .2s ease; }
body.dark { color-scheme:dark; }
.dark :is(.idc-utility,.idc-main-nav,.idc-mobile-menu,.idc-footer,.idc-footer-bottom,.idc-home,.idc-help::before) { background:#151f1b; color:#e6f1eb; border-color:#33473e; }
.dark .idc-home .idc-help::before { box-shadow:0 0 0 100vmax #151f1b; }
.dark :is(.idc-home .idc-help-card,.idc-category-card,.idc-news-panel,.idc-aside-panel,.idc-product-card,.idc-login-form) { background:#202e28; color:#e6f1eb; border-color:#3b5147; }
.dark :is(.idc-shell-nav,.idc-footer,.idc-home,.idc-login-form) :is(h2,h3,a,p,small,label) { color:inherit; }
.dark :is(.idc-category-description,.idc-news-entry,.idc-mobile-menu a) { color:#baccc2; }
.dark .idc-mode { background:#34473e; color:#d6e5dd; }
.dark .idc-mode-thumb { background:#526d5e; }
.dark .idc-mode button[aria-pressed=true] { color:#fff; }
@media(prefers-reduced-motion:reduce) { .idc-mode-thumb { transition:none; } }
.dark .idc-nav-dropdown { background:#202e28; border-color:#3b5147; }
.dark .idc-nav-dropdown a { color:#e6f1eb; }
.dark .idc-nav-dropdown a:hover { background:#2a3c34; }
.dark .idc-nav-group > span { color:#e6f1eb; }
.dark .idc-nav-group:hover > span { color:#4fd185; }
</style>

    <div class="idc-utility"><div class="idc-container idc-utility-inner"><span>{{ __('idchomes.ui_30') }}</span><div class="idc-utility-actions"><livewire:components.cart /><div class="idc-mode" role="group" aria-label="{{ __('idchomes.ui_31') }}">
    <span class="idc-mode-thumb" aria-hidden="true" :style="{transform: 'translateX(' + ({system:0,light:1,dark:2}[theme] ?? 0) * 26 + 'px)'}"></span>
    <button type="button" title="{{ __('idchomes.ui_32') }}" aria-label="{{ __('idchomes.ui_32') }}" :aria-pressed="theme === 'system'" @click="theme = 'system'">◐</button>
    <button type="button" title="{{ __('idchomes.ui_33') }}" aria-label="{{ __('idchomes.ui_33') }}" :aria-pressed="theme === 'light'" @click="theme = 'light'">☀</button>
    <button type="button" title="{{ __('idchomes.ui_34') }}" aria-label="{{ __('idchomes.ui_34') }}" :aria-pressed="theme === 'dark'" @click="theme = 'dark'">☾</button>
</div>
<livewire:components.locale-switch /></div></div></div>
    <nav class="idc-main-nav" aria-label="{{ __('idchomes.ui_35') }}">
        <div class="idc-container idc-main-nav-inner">
            <button type="button" class="idc-menu-button" @click="menuOpen=!menuOpen" :aria-expanded="menuOpen.toString()" aria-label="{{ __('idchomes.ui_36') }}"><span aria-hidden="true" x-text="menuOpen ? '×' : '☰'">☰</span></button>
            <a href="{{ route('home') }}" wire:navigate class="idc-brand" aria-label="{{ __('idchomes.ui_43') }}">@include('brand.logo')</a>
            <div class="idc-nav-links">
                @foreach (\App\Classes\Navigation::getLinks() as $nav)
                    @if(!empty($nav['children']))
                        <div class="idc-nav-group"><span>{{ $nav['name'] }}</span><div class="idc-nav-dropdown">
                            @foreach($nav['children'] as $child)
                                <a href="{{ $child['url'] }}" @if($child['spa'] ?? true) wire:navigate @endif>{{ $child['name'] }}</a>
                            @endforeach
                        </div></div>
                    @else
                        <a href="{{ $nav['url'] }}" @if($nav['spa'] ?? true) wire:navigate @endif>{{ $nav['name'] === 'Announcements' ? __('idchomes.ui_39') : $nav['name'] }}</a>
                    @endif
                @endforeach
            </div>
            <div class="idc-nav-account">
                @auth
                    <livewire:components.notifications />
                    <a href="{{ route('dashboard') }}" wire:navigate class="idc-nav-login">{{ __('idchomes.ui_24') }}</a>
                @else
                    @if(!config('settings.registration_disabled', false))<a href="{{ route('register') }}" wire:navigate class="idc-nav-register">{{ __('idchomes.ui_37') }}</a>@endif
                    <a href="{{ route('login') }}" wire:navigate class="idc-nav-login">{{ __('idchomes.ui_38') }}</a>
                @endauth
            </div>
            <a href="{{ route('cart') }}" wire:navigate class="idc-mobile-cart" aria-label="{{ __('idchomes.ui_4') }}"><x-ri-shopping-bag-3-line class="size-5" /></a>
        </div>
    </nav>
    <div class="idc-mobile-backdrop" x-show="menuOpen" x-cloak x-on:click="menuOpen=false" aria-hidden="true"></div>
    <section class="idc-mobile-menu idc-mobile-drawer" x-show="menuOpen" x-cloak role="dialog" aria-modal="true" aria-label="{{ __('idcmobile.menu') }}" x-on:resize.window="if(window.innerWidth>=768) menuOpen=false">
        <div class="idc-drawer-heading"><strong>{{ __('idcmobile.menu') }}</strong><button type="button" x-on:click="menuOpen=false" aria-label="{{ __('idcmobile.close') }}"><x-ri-close-line class="size-6" /></button></div>
        <div class="idc-drawer-content" x-on:click="if($event.target.closest('a')) menuOpen=false">
        @auth
            <x-navigation.sidebar-links />
            <div class="idc-drawer-logout"><livewire:auth.logout /></div>
        @else
            @foreach(\App\Classes\Navigation::getLinks() as $nav)
                @if(!empty($nav['children']))<details><summary>{{ $nav['name'] }}</summary>@foreach($nav['children'] as $child)<a href="{{ $child['url'] }}" wire:navigate>{{ $child['name'] }}</a>@endforeach</details>
                @else<a href="{{ $nav['url'] }}" wire:navigate>{{ $nav['name'] === 'Announcements' ? __('idcmobile.announcements') : $nav['name'] }}</a>@endif
            @endforeach
            <a href="{{ route('login') }}" wire:navigate>{{ __('auth.sign_in') }}</a><livewire:components.locale-switch />
        @endauth
        </div>
    </section>
</div>
