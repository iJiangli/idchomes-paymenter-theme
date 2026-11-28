<footer style="flex:1 1 100%;width:100%;min-width:0" class="idc-footer">
    <style>
.idc-footer .idc-footer-reference {
    width: min(calc(100% - 48px), 1280px);
    grid-template-columns: minmax(0, 300px) repeat(4, minmax(0, 1fr));
    gap: 32px;
    padding-block: 48px 54px;
}
.idc-footer-reference h2 { font-size:17px; font-weight:500; margin:0 0 12px; }
.idc-footer-reference p { max-width:285px; margin-top:22px; font-size:14px; line-height:24px; }
.idc-footer-reference .idc-footer-links > a:not(.idc-footer-logo) {
    display:flex; align-items:center; gap:10px; width:fit-content; min-height:33px;
    font-size:15px; margin:0; transition:color .2s ease, transform .2s ease;
}
.idc-footer-reference a img { flex:none; }
.idc-footer-reference .idc-footer-links > a:is(:hover,:focus-visible):not(.idc-footer-logo) { color:#16824b; transform:translateX(4px); }
.dark .idc-footer-reference .idc-footer-links > a:is(:hover,:focus-visible):not(.idc-footer-logo) { color:#75e4a5; }
.idc-footer-reference a:focus-visible { outline:2px solid currentColor; outline-offset:3px; }
@media(max-width:767px) {
    .idc-footer .idc-footer-reference { grid-template-columns:repeat(2,minmax(0,1fr)); padding-block:36px; }
}
@media(prefers-reduced-motion:reduce) {
    .idc-footer-reference .idc-footer-links > a:not(.idc-footer-logo) { transition:none; }
    .idc-footer-reference .idc-footer-links > a:is(:hover,:focus-visible):not(.idc-footer-logo) { transform:none; }
}
</style>
    <style>
.idc-footer-section h2 button { display:none; }
@media (max-width:767px) {
    .idc-footer .idc-footer-reference { width:calc(100% - 72px); display:block; padding-block:44px 36px; }
    .idc-footer-reference p { max-width:none; margin-top:14px; margin-bottom:34px; }
    .idc-footer-reference .idc-footer-section h2 { margin:0; }
    .idc-footer-section h2 span { display:none; }
    .idc-footer-section h2 button { display:flex; width:100%; min-height:60px; align-items:center; justify-content:space-between; text-align:start; font-size:18px; }
    .idc-footer-section h2 button i { width:12px; height:12px; margin-inline-end:6px; border:solid #9ba5b2; border-width:0 2px 2px 0; transform:rotate(45deg); transition:transform .2s ease; }
    .idc-footer-section.is-expanded h2 button i { transform:rotate(225deg); }
    .idc-footer-section:not(.is-expanded) .idc-footer-links { display:none; }
    .idc-footer-reference .idc-footer-links > a { min-height:40px; }
}
@media (max-width:375px) { .idc-footer .idc-footer-reference { width:calc(100% - 48px); } }
@media (prefers-reduced-motion:reduce) { .idc-footer-section h2 button i { transition:none; } }
</style>
<div class="idc-container idc-footer-grid idc-footer-reference">
        <div>
            <a href="{{ route('home') }}" wire:navigate class="idc-footer-logo">@include('brand.logo')</a>
            <p>{{ __('idchomes.ui_18') }}</p>
        </div>
        <div class="idc-footer-section" x-data="{ expanded: false }" :class="{ 'is-expanded': expanded }">
            <h2><span>{{ __('idchomes.ui_19') }}</span><button type="button" @click="expanded = !expanded" :aria-expanded="expanded">{{ __('idchomes.ui_19') }}<i aria-hidden="true"></i></button></h2>
            <div class="idc-footer-links">
            <a href="/products/module" wire:navigate>Module</a>
            <a href="/products/special-events" wire:navigate>{{ __('idchomes.ui_20') }}</a>
            <a href="/products/Los-Angeles" wire:navigate>{{ __('idchomes.ui_21') }}</a>
            </div>
        </div>
        <div class="idc-footer-section" x-data="{ expanded: false }" :class="{ 'is-expanded': expanded }">
            <h2><span>{{ __('idchomes.ui_22') }}</span><button type="button" @click="expanded = !expanded" :aria-expanded="expanded">{{ __('idchomes.ui_22') }}<i aria-hidden="true"></i></button></h2>
            <div class="idc-footer-links">
            <a href="/tickets" wire:navigate>{{ __('idchomes.ui_23') }}</a>
            <a href="/services" wire:navigate>{{ __('idchomes.ui_24') }}</a>
            <a href="/invoices" wire:navigate>{{ __('idchomes.ui_12') }}</a>
            </div>
        </div>
        <div class="idc-footer-section" x-data="{ expanded: false }" :class="{ 'is-expanded': expanded }">
            <h2><span>{{ __('idchomes.ui_25') }}</span><button type="button" @click="expanded = !expanded" :aria-expanded="expanded">{{ __('idchomes.ui_25') }}<i aria-hidden="true"></i></button></h2>
            <div class="idc-footer-links">
            <a href="/dashboard" wire:navigate>{{ __('idchomes.ui_26') }}</a>
            <a href="/cart" wire:navigate>{{ __('idchomes.ui_27') }}</a>
            <a href="/account" wire:navigate>{{ __('idchomes.ui_28') }}</a>
            </div>
        </div>
        <div class="idc-footer-section" x-data="{ expanded: false }" :class="{ 'is-expanded': expanded }">
            <h2><span>{{ __('idchomes.ui_29') }}</span><button type="button" @click="expanded = !expanded" :aria-expanded="expanded">{{ __('idchomes.ui_29') }}<i aria-hidden="true"></i></button></h2>
            <div class="idc-footer-links">
            <a href="https://t.me/idchomes"><img src="{{ asset('idchomes-brand/telegram12.svg') }}" width="18" height="18" alt=""> Telegram</a>
            <a href="mailto:support@idc.homes"><img src="{{ asset('idchomes-brand/email-colored.svg') }}" width="18" height="18" alt=""> E-mail</a>
            </div>
        </div>
    </div>
    <div class="idc-footer-bottom"><div class="idc-container"><span>© {{ date('Y') }} {{ __('idchomes.ui_42') }}</span><span><a href="https://www.idc.homes/" target="_blank" rel="noopener noreferrer">{{ __('general.powered_by') }} IDC.HOMES</a></span></div></div>
</footer>
