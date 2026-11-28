@php
    $url = function ($key, $fallback = null) {
        $path = theme($key);
        if (is_string($path) && $path !== '' && !str_contains($path, '..') && !preg_match('~^[a-z]+:|^/~i', $path)) return Storage::disk('public')->url($path);
        return $fallback;
    };
    $siteLight = config('settings.logo') ? Storage::disk('public')->url(config('settings.logo')) : asset('idchomes-brand/logo.svg');
    $light = $url('brand_light', $siteLight);
    $siteDark = config('settings.logo_dark') ? Storage::disk('public')->url(config('settings.logo_dark')) : $light;
    $dark = $url('brand_dark', $siteDark);
    $mobile = $url('brand_mobile');
@endphp
<picture class="idc-brand-light">
    @if($mobile)<source media="(max-width: 767px)" srcset="{{ $mobile }}">@endif
    <img src="{{ $light }}" alt="{{ config('app.name') }}">
</picture>
<picture class="idc-brand-dark">
    @if($mobile)<source media="(max-width: 767px)" srcset="{{ $mobile }}">@endif
    <img src="{{ $dark }}" alt="{{ config('app.name') }}">
</picture>
