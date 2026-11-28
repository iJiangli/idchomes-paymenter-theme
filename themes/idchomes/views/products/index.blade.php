<div class="idc-products-page" x-data="{ query: $persist('').as('idc-catalog-query-{{ $category->id }}'), introExpanded: false }">
<style>
.idc-products-page {
    --catalog-bg: #f5f5f6;
    --catalog-card: #fff;
    --catalog-text: #172521;
    --catalog-link: #147346;
    --catalog-active: #e0f4e8;
    background: var(--catalog-bg);
    color: var(--catalog-text);
}
.dark .idc-products-page {
    --catalog-bg: #141e19;
    --catalog-card: #213129;
    --catalog-text: #e5f0e9;
    --catalog-link: #90e3b0;
    --catalog-active: #2c4b3b;
}
.idc-products-page .idc-container { width: min(calc(100% - 48px), 1280px); }
.idc-products-page .idc-products-banner { min-height: 148px; background: linear-gradient(105deg,#1e9e52,#49c36e); }
.dark .idc-products-page .idc-products-banner { background: linear-gradient(105deg,#125b39,#207448); }
.idc-products-page .idc-products-banner h1 { font-size: clamp(26px,4vw,38px); font-weight: 500; }
.idc-products-page .idc-products-layout { grid-template-columns: 280px minmax(0,1fr); gap: 40px; padding-block: 48px 72px; }
.idc-products-page .idc-aside-panel { background: transparent; border: 0; color: var(--catalog-text); }
.idc-products-page .idc-aside-panel a { color: var(--catalog-link); border-radius: 4px; }
.idc-products-page .idc-aside-panel a:is(.idc-active,:hover,:focus-visible) { background: var(--catalog-active); }
.idc-products-page .idc-products-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
.idc-products-page .idc-subcategories { margin-bottom: 28px; }
.idc-products-page .idc-product-card {
    background: var(--catalog-card); color: var(--catalog-text); border: 1px solid transparent;
    border-radius: 8px; padding: 28px 24px 24px; text-align: center;
    box-shadow: 0 10px 32px #0000000e; transition: box-shadow .2s ease, transform .2s ease;
    display:flex; flex-direction:column; align-items:stretch; min-height:360px;
}
.idc-products-page .idc-product-card:is(:hover,:focus-within) { transform: translateY(-3px); box-shadow: 0 14px 34px #0002; }
.idc-products-page .idc-product-image { width:86px; height:86px; object-fit:cover; margin:0 auto 14px; border-radius:6px; flex:0 0 auto; }
.idc-products-page .idc-product-card h2 { font-size: 20px; font-weight: 500; min-height:56px; display:grid; place-items:center; margin:0 0 12px; }
.idc-products-page .idc-product-price { font-size: 28px; color: inherit; margin-bottom: 16px; }
.idc-products-page .idc-product-description { text-align:left; max-height: 140px; overflow: auto; color: inherit; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; margin-bottom: 20px; flex: 1 1 auto; }
.idc-products-page .idc-buy,.idc-products-page .idc-disabled-buy { width: 100%; margin-top: auto; align-self: stretch; padding: 11px 15px; color:#fff; background:var(--idc-green); font-size:14px; border-radius:3px; font-weight:650; display:block; }
.idc-products-page .idc-disabled-buy { background:#b8c0ba; cursor:not-allowed; }
.idc-products-page .idc-product-link { color:var(--idc-green); font-size:13px; margin-top:12px; display:block; }
.dark .idc-products-page .idc-disabled-buy { background: #2f4138; color: #c2d4ca; }
body:has(.idc-products-page) .idc-footer { margin-top: 0; }
@media (max-width: 1000px) { .idc-products-page .idc-products-layout { grid-template-columns: 200px minmax(0,1fr); gap: 24px; } }
@media (max-width: 767px) { .idc-products-page .idc-container { width: calc(100% - 32px); } .idc-products-page .idc-products-banner { min-height: 96px; } .idc-products-page .idc-products-layout { padding-block: 24px 40px; } .idc-products-page .idc-products-grid { grid-template-columns: minmax(0,1fr); } .idc-products-page .idc-product-card { min-height:auto; } }
@media (prefers-reduced-motion: reduce) { .idc-products-page .idc-product-card { transition: none; } .idc-products-page .idc-product-card:is(:hover,:focus-within) { transform: none; } }
</style>
    <section class="idc-products-banner"><div class="idc-container"><h1>{{ $category->name }}</h1></div></section>
    <div class="idc-container idc-products-layout">
        <aside class="idc-products-aside" aria-label="{{ __('idchomes.ui_1') }}"><div class="idc-aside-panel"><h2>{{ __('idchomes.ui_2') }}</h2>
            @foreach($categories as $item)
                <a href="{{ route('category.show', ['category' => $item->slug]) }}" wire:navigate @class(['idc-active' => $category->id === $item->id])>{{ $item->name }}</a>
            @endforeach
            @foreach($childCategories as $child)
                <a href="{{ route('category.show', ['category' => $child->slug]) }}" wire:navigate>{{ $child->name }}</a>
            @endforeach
        </div><div class="idc-aside-panel"><h2>{{ __('idchomes.ui_3') }}</h2><a href="{{ route('cart') }}" wire:navigate>{{ __('idchomes.ui_4') }}</a></div></aside>
        <div class="idc-products-main">
            <div class="idc-catalog-tools"><label><span>{{ __('idccatalog.all_categories') }}</span><select x-on:change="if($event.target.value) window.location.assign($event.target.value)">@foreach(collect($categories)->merge($childCategories)->unique('id') as $catalogCategory)<option value="{{ route('category.show',['category'=>$catalogCategory->slug]) }}" @selected($catalogCategory->id === $category->id)>{{ $catalogCategory->name }}</option>@endforeach</select></label><label><span>{{ __('idccatalog.search') }}</span><input type="search" x-model.debounce.150ms="query" placeholder="{{ __('idccatalog.search_placeholder') }}"></label></div>

            @if($category->description)<div class="idc-category-summary"><div class="idc-category-intro prose" :class="{ 'idc-intro-expanded': introExpanded }">{!! $category->description !!}</div><button class="idc-catalog-expand" type="button" x-on:click="introExpanded=!introExpanded" :aria-expanded="introExpanded.toString()"><span x-show="!introExpanded">{{ __('idccatalog.expand') }}</span><span x-show="introExpanded" x-cloak>{{ __('idccatalog.collapse') }}</span></button></div>@endif
            @if(count($childCategories))
                <div class="idc-products-grid idc-subcategories">
                    @foreach($childCategories as $child)
                        <a class="idc-product-card" href="{{ route('category.show', ['category' => $child->slug]) }}" wire:navigate>
                            @if($child->image)<img src="{{ Storage::url($child->image) }}" alt="" loading="lazy" class="idc-product-image">@endif
                            <h2>{{ $child->name }}</h2><span class="idc-product-link">{{ __('idchomes.ui_5') }} →</span>
                        </a>
                    @endforeach
                </div>
            @endif
            <div class="idc-products-grid">
                @foreach($products as $product)
                    <article class="idc-product-card" data-search="{{ mb_strtolower($product->name . ' ' . strip_tags($product->description ?? ''), 'UTF-8') }}" x-show="!query.trim() || $el.dataset.search.includes(query.trim().toLocaleLowerCase())">
                        @if($product->image)<img src="{{ Storage::url($product->image) }}" alt="" loading="lazy" class="idc-product-image">@endif
                        <h2>{{ $product->name }}</h2>
                        <div class="idc-product-price">{{ $product->price()->formatted->price }}</div>
                        @if($product->description)<div class="idc-product-description prose">{!! $product->description !!}</div>@endif
                        @if($product->description)<p class="idc-product-excerpt">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($product->description), ENT_QUOTES, 'UTF-8')), 110) }}</p>@endif
                        @if($product->stock === 0 || !$product->price()->available)
                            <span class="idc-disabled-buy" aria-disabled="true">{{ __('idchomes.ui_6') }}</span>
                            <a class="idc-product-link" href="{{ route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}" wire:navigate>{{ __('idchomes.ui_7') }} →</a>
                        @else
                            <a class="idc-buy" href="{{ theme('direct_checkout', false) ? route('products.checkout', ['category' => $product->category, 'product' => $product->slug]) : route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}" wire:navigate>{{ __('idchomes.ui_8') }}</a>
                            @if(theme('direct_checkout', false))<a class="idc-product-link" href="{{ route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}" wire:navigate>{{ __('idchomes.ui_7') }} →</a>@endif
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</div>

@include('brand.catalog-mobile')
