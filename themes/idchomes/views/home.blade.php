<div class="idc-home">
<style>
.idc-home .idc-news {
    position: relative;
    isolation: isolate;
    width: min(100%, 928px);
    margin-inline: auto;
    padding-block: 56px 72px;
}
.idc-home .idc-news::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background: #f5f5f6;
    box-shadow: 0 0 0 100vmax #f5f5f6;
    clip-path: inset(0 -100vmax);
}
.dark .idc-home .idc-news::before {
    background: #17211d;
    box-shadow: 0 0 0 100vmax #17211d;
}
body:not(.dark) .idc-footer { background: #fff; }
@media (max-width: 640px) {
    .idc-home .idc-news { padding-block: 32px 40px; }
}

.dark .idc-home .idc-category-card .idc-category-icon,
.dark .idc-home .idc-help .idc-help-card img {
    background: transparent;
    padding: 0;
    border-radius: 0;
}
.dark .idc-home .idc-help-card img[src$="shortcut-hosting-v2.svg"] { content: url("/idchomes-brand/shortcut-hosting-night.svg"); }
.dark .idc-home .idc-help-card img[src$="shortcut-billing-v2.svg"] { content: url("/idchomes-brand/shortcut-billing-night.svg"); }
.dark .idc-home .idc-help-card img[src$="shortcut-support-v2.svg"] { content: url("/idchomes-brand/shortcut-support-night.svg"); }
</style>
<style>
.idc-news-announcements .idc-announcements-home { margin-top:0; width:100%; max-width:none; padding:0; }
.idc-news-announcements .idc-announcements-heading { display:none; }
.idc-news-announcements .idc-announcements-list { grid-template-columns:minmax(0,1fr); }
</style>

<style>
.idc-home .idc-category-card { transition:transform .22s ease,box-shadow .22s ease; }
.idc-home .idc-category-image { transition:transform .22s ease; }
.idc-home .idc-category-icon { width:40px;height:40px;object-fit:contain;background:#fff;border-radius:6px; }
.idc-home .idc-category-card:is(:hover,:focus-within) { transform:translateY(-4px);box-shadow:0 10px 28px #0003; }
.idc-home .idc-category-card:is(:hover,:focus-within) .idc-category-image { transform:translateY(-4px); }
.idc-home .idc-category-card a:focus-visible { outline:2px solid #2a9a61;outline-offset:4px; }
@media(prefers-reduced-motion:reduce) {
 .idc-home .idc-category-card,.idc-home .idc-category-image { transition:none; }
 .idc-home .idc-category-card:is(:hover,:focus-within),.idc-home .idc-category-card:is(:hover,:focus-within) .idc-category-image { transform:none; }
}
</style>
<style>
.idc-home .idc-help-card { transition:transform .22s ease,box-shadow .22s ease; }
.idc-home .idc-help-card img { transition:transform .25s ease; }
.idc-home .idc-help-card:is(:hover,:focus-visible) { transform:translateY(-4px); box-shadow:0 10px 28px #0002; }
.idc-home .idc-help-card:is(:hover,:focus-visible) img { transform:translateY(-4px); }
@media(prefers-reduced-motion:reduce) {
 .idc-home .idc-help-card,.idc-home .idc-help-card img { transition:none; }
 .idc-home .idc-help-card:is(:hover,:focus-visible),.idc-home .idc-help-card:is(:hover,:focus-visible) img { transform:none; }
}
</style>

<style>.idc-home .idc-help{position:relative;isolation:isolate;padding-bottom:48px}.idc-home .idc-help::before{content:'';position:absolute;inset:-48px 0 0;background:#f5f5f7;box-shadow:0 0 0 100vmax #f5f5f7;clip-path:inset(0 -100vmax);z-index:-1}.idc-home .idc-help h2{font-size:26px;font-weight:400}.idc-home .idc-help-card{border:0;border-radius:7px;background:#fff;box-shadow:0 4px 24px #0001}.idc-home .idc-help-card img{flex:none}@media(min-width:768px){.idc-home .idc-help-grid{max-width:690px;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}.idc-home .idc-help-card{min-height:182px;gap:16px}}</style>
<style>
.idc-home {
    --idc-section-bg: #f5f6f5;
    --idc-card-bg: #fff;
    --idc-card-border: #e2e8e4;
    background: var(--idc-section-bg);
}
.dark .idc-home {
    --idc-section-bg: #151f1b;
    --idc-card-bg: #202e28;
    --idc-card-border: #3b5147;
}
.idc-home .idc-help::before,
.idc-home .idc-news::before { content: none; }
.idc-home .idc-help,
.idc-home .idc-services,
.idc-home .idc-news {
    width: min(100%, 928px);
    margin-inline: auto;
}
.idc-home .idc-help-grid { max-width: 690px; }
.idc-home :is(.idc-help-card, .idc-category-card, .idc-news-list) {
    background: var(--idc-card-bg);
    border: 1px solid var(--idc-card-border);
    border-radius: 8px;
}

body:has(.idc-home) .idc-footer { margin-top: 0; }
.idc-home .idc-home-content { padding-bottom: 0; }
.idc-home .idc-news { margin-bottom: 0; padding-bottom: 48px; }
.dark .idc-home .idc-news-item a.idc-news-read { background: #244b38; color: #dcf8e7; }
.dark .idc-home .idc-news-item a.idc-news-read:is(:hover,:focus-visible) { background: #326049; color: #fff; }
@media (max-width:640px) { .idc-home .idc-news { padding-bottom: 32px; } }
</style>
<style>
.dark .idc-home {
    --idc-section-bg: #141e19;
    --idc-card-bg: #213129;
    --idc-card-border: #425b4d;
    color: #edf6f0;
}
.dark .idc-home :is(.idc-help-card img, .idc-category-icon) {
    background: #bddbc9;
    border-radius: 8px;
    padding: 4px;
}
.dark .idc-home :is(.idc-category-description, .idc-news-summary, .idc-news-date),
.dark .idc-footer .idc-footer-reference p,
.dark .idc-footer .idc-footer-bottom {
    color: #c3d5ca;
}
.dark .idc-home .idc-category-card .idc-green-link { color: #8beab0; }
.dark .idc-shell-nav :is(.idc-menu-button, .idc-mobile-cart) { color: #dcece3; }
</style>
<style>
.idc-home .idc-category-card .idc-category-icon {
    background: transparent;
    padding: 0;
}
.dark .idc-home .idc-category-icon[src$="category-module.svg"] { content: url('/idchomes-brand/category-module-dark.svg'); }
.dark .idc-home .idc-category-icon[src$="category-promotion.svg"] { content: url('/idchomes-brand/category-promotion-dark.svg'); }
.dark .idc-home .idc-category-icon[src$="category-location.svg"] { content: url('/idchomes-brand/category-location-dark.svg'); }
</style>

    <section class="idc-banner" aria-labelledby="idc-hero-title">
        <img src="{{ asset('idchomes-brand/home-banner-v3.svg') }}" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center bottom;pointer-events:none">
        <div class="idc-banner-inner">
            <h1 id="idc-hero-title" style="font-size:clamp(30px,2.5vw,48px)">{{ __('idchomes.ui_9') }}</h1>
        </div>
    </section>

    <div class="idc-container idc-home-content">
        <section class="idc-help" aria-labelledby="idc-help-title">
            <h2 id="idc-help-title">{{ __('idchomes.ui_10') }}</h2>
            <div class="idc-help-grid">
                <a class="idc-help-card" href="{{ $categories->isNotEmpty() ? route('category.show', ['category' => $categories->first()->slug]) : '#idc-services' }}" wire:navigate>
                    <img src="{{ asset('idchomes-brand/shortcut-hosting-v2.svg') }}" width="64" height="64" alt=""><span>{{ __('idchomes.ui_11') }}</span>
                </a>
                <a class="idc-help-card" href="{{ route('invoices') }}" wire:navigate>
                    <img src="{{ asset('idchomes-brand/shortcut-billing-v2.svg') }}" width="64" height="64" alt=""><span>{{ __('idchomes.ui_12') }}</span>
                </a>
                <a class="idc-help-card" href="{{ route('tickets') }}" wire:navigate>
                    <img src="{{ asset('idchomes-brand/shortcut-support-v2.svg') }}" width="64" height="64" alt=""><span>{{ __('idchomes.ui_13') }}</span>
                </a>
            </div>
        </section>

        <section class="idc-services" id="idc-services" aria-labelledby="idc-services-title">
            <h2 id="idc-services-title">{{ __('idchomes.ui_14') }}</h2>
            @if($categories->isNotEmpty())
                <div class="idc-category-grid">
                    @foreach ($categories as $category)
                        <article class="idc-category-card">
                            @if($category->image)
                                <img src="{{ Storage::url($category->image) }}" alt="" loading="lazy" class="idc-category-image">
                            @else
                                <img class="idc-category-image idc-category-icon" src="{{ asset('idchomes-brand/' . match (strtolower(trim($category->name))) {
    'module' => 'category-module.svg',
    '特别活动', '特別活動' => 'category-promotion.svg',
    '美国洛杉矶', '美國洛杉磯' => 'category-location.svg',
    default => 'shortcut-hosting-v2.svg',
}) }}" width="40" height="40" alt="" loading="lazy">
                            @endif
                            <h3>{{ $category->name }}</h3>
                            @if(theme('show_category_description', true) && $category->description)
                                <div class="idc-category-description prose">{!! $category->description !!}</div>
                            @endif
                            <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="idc-green-link">{{ __('idchomes.ui_15') }} <span aria-hidden="true">→</span></a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="idc-empty">{{ __('idchomes.ui_16') }}</div>
            @endif
        </section>

        <section class="idc-news" aria-labelledby="idc-news-title">
            <h2 id="idc-news-title">{{ __('idchomes.ui_17') }}</h2>
            <div class="idc-news-announcements">
                {!! hook('pages.home') !!}
            </div>
        </section>
    </div>
</div>
