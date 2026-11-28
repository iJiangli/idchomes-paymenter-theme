@php
    $safeColor = function ($value, $fallback) {
        if (!is_string($value)) return $fallback;
        try { return \Spatie\Color\Factory::fromString(trim($value))->toHex()->__toString(); } catch (\Throwable $e) { return $fallback; }
    };
    $preset = theme('color_preset', 'custom');
    $palettes = [
        'classic'=>['#25a75b','#0d5935','#ffffff','#27332d','#e5e8e7','#151f1b','#e6f1eb','#33473e'],
        'business'=>['#2563eb','#1e40af','#ffffff','#1e293b','#dbe3ef','#111827','#e2e8f0','#334155'],
        'tech'=>['#8b5cf6','#6d28d9','#faf9ff','#29243b','#e5ddf5','#141020','#eee8ff','#40344f'],
    ];
    $p=$palettes[$preset] ?? [
        $safeColor(theme('primary'),'#25a75b'),$safeColor(theme('secondary'),'#0d5935'),$safeColor(theme('background'),'#ffffff'),$safeColor(theme('base'),'#27332d'),$safeColor(theme('neutral'),'#e5e8e7'),
        $safeColor(theme('dark-background'),'#151f1b'),$safeColor(theme('dark-base'),'#e6f1eb'),$safeColor(theme('dark-neutral'),'#33473e'),
    ];
    $darkPrimary=$preset==='custom' ? $safeColor(theme('dark-primary'),$p[0]) : $p[0];
    $size=fn($key,$default)=>max(40,min(400,(int)(theme($key) ?: $default)));
    $radius=max(0,min(32,(int)theme('corner_radius',6)));
@endphp
<style>
:root { --idc-green:{{ $p[0] }}; --idc-deep:{{ $p[1] }}; --idc-ink:{{ $p[3] }}; --idc-border:{{ $p[4] }}; --idc-brand-bg:{{ $p[2] }}; --idc-brand-text:{{ $p[3] }}; --idc-radius:{{ $radius }}px; }
body.dark { --idc-green:{{ $darkPrimary }}; --idc-brand-bg:{{ $p[5] }}; --idc-brand-text:{{ $p[6] }}; --idc-border:{{ $p[7] }}; }
.idc-brand-dark { display:none; } .dark .idc-brand-light { display:none; } .dark .idc-brand-dark { display:block; }
.idc-brand :is(picture,img) { width:{{ $size('logo_width',156) }}px; } .idc-brand img { height:auto; max-height:72px; object-fit:contain; }
.idc-footer-logo img { width:{{ $size('footer_width',156) }}px; height:auto; }
.idc-auth-logo img { width:{{ $size('auth_width',190) }}px; height:auto; }
body :is(.idc-home,.idc-main-nav,.idc-mobile-menu,.idc-footer,.idc-footer-bottom,.idc-help::before,.idc-news-panel,.idc-aside-panel,.idc-product-card,.idc-category-card) { background-color:var(--idc-brand-bg); color:var(--idc-brand-text); border-color:var(--idc-border); }
body .idc-home .idc-help::before { box-shadow:0 0 0 100vmax var(--idc-brand-bg); }
body :is(.idc-buy,.idc-nav-register,.idc-help-card,.idc-product-card,.idc-category-card,.idc-news-panel,.idc-aside-panel,.idc-auth-card,.idc-auth-card button[type=submit]) { border-radius:var(--idc-radius); }
body .idc-auth-card button[type=submit],body .idc-nav-register,body .idc-buy { background:var(--idc-green); }
body .idc-auth-card button[type=submit]:hover { background:var(--idc-deep); }
body .idc-auth-card a { color:var(--idc-deep); }
body:has(.idc-auth) { background:linear-gradient(180deg,var(--idc-deep),var(--idc-green)); }
@media(max-width:767px) { .idc-brand :is(picture,img) { width:{{ $size('mobile_width',120) }}px; } }
</style>

@php
    $idcHsl = fn($color) => str_replace(',', '', preg_replace('/^hsl\((.+)\)$/', '$1', \Spatie\Color\Factory::fromString($color)->toHsl()->__toString()));
@endphp
<style>
.idc-client-layout { --color-primary:{{ $idcHsl($p[0]) }}; --color-secondary:{{ $idcHsl($p[1]) }}; --color-neutral:{{ $idcHsl($p[4]) }}; --color-base:{{ $idcHsl($p[3]) }}; --color-background:{{ $idcHsl($p[2]) }}; --color-background-secondary:145 18% 97%; padding-top:106px; background:color-mix(in srgb,var(--idc-green) 3%,var(--idc-brand-bg)); color:var(--idc-brand-text); min-height:100vh; }
.dark .idc-client-layout { --color-primary:{{ $idcHsl($darkPrimary) }}; --color-neutral:{{ $idcHsl($p[7]) }}; --color-base:{{ $idcHsl($p[6]) }}; --color-background:{{ $idcHsl($p[5]) }}; --color-background-secondary:150 16% 14%; }
.idc-client-layout #main-aside { top:106px; margin-top:0; height:calc(100dvh - 106px); overflow-y:auto; width:256px; padding:20px 12px; background:var(--idc-brand-bg); border-color:var(--idc-border); }
.idc-client-layout #main-aside > div { padding:0; }
.idc-client-layout #main-aside a,.idc-client-layout #main-aside button { min-height:46px; border-radius:var(--idc-radius); }
.idc-client-layout #main-aside [class~="bg-primary/5"] { background:color-mix(in srgb,var(--idc-green) 11%,transparent); box-shadow:inset 3px 0 var(--idc-green); }
.idc-client-layout main { margin-top:0!important; padding:32px 32px 48px; }
.idc-client-dashboard { max-width:1280px; margin:0 auto!important; width:100%; padding:0!important; }
.idc-client-dashboard h1 { color:var(--idc-brand-text); letter-spacing:-.02em; }
.idc-client-dashboard > p { margin-top:10px; margin-bottom:24px; line-height:1.7; }
.idc-client-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:18px; margin:24px 0 28px; }
.idc-client-stat { display:flex; align-items:center; gap:16px; padding:22px; background:var(--idc-brand-bg); border:1px solid var(--idc-border); border-radius:var(--idc-radius); box-shadow:0 3px 14px #102a1905; transition:border-color .15s,box-shadow .15s; }
.idc-client-stat:hover { border-color:var(--idc-green); box-shadow:0 6px 20px #102a1910; }
.idc-client-stat-icon { display:grid; place-items:center; width:46px; height:46px; border-radius:12px; background:color-mix(in srgb,var(--idc-green) 10%,transparent); color:var(--idc-green); flex-shrink:0; }
.idc-client-stat small { display:block; font-size:13px; opacity:.75; }.idc-client-stat strong { display:block; font-size:30px; font-weight:700; line-height:1.25; margin-top:5px; }
.idc-client-stat-arrow { margin-inline-start:auto; color:var(--idc-green); font-size:22px; }
.idc-client-dashboard > .grid { gap:24px; margin-top:0; }.idc-client-dashboard > .grid > .grid { gap:24px; }
.idc-client-dashboard > .grid > .grid > div { background:var(--idc-brand-bg); border:1px solid var(--idc-border); border-radius:var(--idc-radius); padding:22px; box-shadow:0 3px 14px #102a1905; }
.idc-client-dashboard h2 { font-size:17px; }.idc-client-dashboard h2 + a { color:var(--idc-green); }
.idc-client-dashboard .space-y-4 { margin-bottom:16px; }
.idc-client-dashboard .idc-client-empty { min-height:100px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:9px; padding:20px; color:var(--idc-brand-text); opacity:.8; font-size:14px; text-align:center; }
.idc-client-empty-mark { display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:color-mix(in srgb,var(--idc-green) 10%,transparent);color:var(--idc-green); }
.idc-client-layout a:focus-visible,.idc-client-layout button:focus-visible { outline:2px solid var(--idc-green);outline-offset:3px; }
@media(max-width:767px) { .idc-client-layout main { padding:22px 16px 32px; }.idc-client-stats { gap:12px;grid-template-columns:1fr; }.idc-client-stat { padding:16px; }.idc-client-dashboard > .grid > .grid > div { padding:18px; } }
@media(prefers-reduced-motion:reduce) { .idc-client-stat { transition:none; } }
</style>
