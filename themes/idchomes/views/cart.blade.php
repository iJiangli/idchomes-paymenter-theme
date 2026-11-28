<div class="idc-cart-page"><header class="idc-cart-hero"><div class="idc-cart-container"><h1>{{ __('idccart.title') }}</h1><nav aria-label="{{ __('idccart.breadcrumb') }}"><a href="{{ route('home') }}" wire:navigate>{{ __('idccart.home') }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ __('idccart.title') }}</span></nav></div></header><div class="idc-cart-container idc-cart-body"><div class="idc-cart-step"><strong>01 <span>{{ __('idccart.review') }}</span></strong><span aria-hidden="true">→</span><span>02 {{ __('idccart.checkout') }}</span></div>
    <div class="idc-cart-grid">
        <div class="idc-cart-items"><div class="idc-cart-section-heading"><h2>{{ __('idccart.selected') }}</h2><a href="{{ route('home') }}" wire:navigate>{{ __('idccart.continue') }} ›</a></div>
            @if (Cart::items()->count() === 0)
            <div class="idc-cart-empty"><x-ri-shopping-bag-line class="size-10" /><h2>{{ __('product.empty_cart') }}</h2><p>{{ __('idccart.empty_help') }}</p><a class="idc-cart-continue" href="{{ route('home') }}" wire:navigate>{{ __('idccart.continue') }}</a></div>
            @endif
            @foreach (Cart::items() as $item)
            <div class="idc-cart-item" wire:key="cart-item-{{ $item->id }}">
                <div class="flex flex-col gap-1">
                    <h2 class="text-2xl font-semibold">
                        {{ $item->product->name }}
                    </h2>
                    <p class="text-sm">
                        @foreach ($item->config_options as $option)
                        {{ $option['option_name'] }}: {{ $option['value_name'] }}<br>
                        @endforeach
                    </p>
                </div>
                <div class="idc-cart-item-price">
                    <h3 class="text-xl font-semibold p-1">
                        {{ $item->price->format($item->price->total * $item->quantity) }} @if ($item->quantity > 1)
                        ({{ $item->price }} each)
                        @endif
                    </h3>
                    <div class="flex flex-row gap-2 idc-cart-item-actions">
                        @if ($item->product->allow_quantity == 'combined')
                        <div class="flex flex-row gap-1 items-center mr-4">
                            <x-button.secondary
                                wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                class="h-full !w-fit">
                                -
                            </x-button.secondary>
                            <x-form.input class="h-10 text-center" disabled divClass="!mt-0 !w-14" value="{{ $item->quantity }}" name="quantity" />
                            <x-button.secondary
                                wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }});"
                                class="h-full !w-fit">
                                +
                            </x-button.secondary>
                        </div>
                        @endif
                        <a href="{{ route('products.checkout', [$item->product->category, $item->product, 'edit' => $item->id]) }}"
                            wire:navigate>
                            <x-button.primary class="h-fit w-fit">
                                {{ __('product.edit') }}
                            </x-button.primary>
                        </a>
                        <x-button.danger wire:click="removeProduct({{ $item->id }})" class="h-fit !w-fit">
                            <x-loading target="removeProduct({{ $item->id }})" />
                            <div wire:loading.remove wire:target="removeProduct({{ $item->id }})">
                                {{ __('product.remove') }}
                            </div>
                        </x-button.danger>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="flex flex-col gap-4">
            @if (Cart::items()->count() > 0)
            <div class="idc-cart-summary">
                <h2 class="text-2xl font-semibold mb-3">
                    {{ __('product.order_summary') }}
                </h2>
                <div class="idc-cart-coupon-row">
                    @if(!$coupon)
                    <x-form.input wire:model="coupon" name="coupon" :label="__('idccart.coupon')" :placeholder="__('idccart.coupon_placeholder')" />
                    <x-button.primary wire:click="applyCoupon" class="h-fit !w-fit mb-0.5" wire:loading.attr="disabled">
                        <x-loading target="applyCoupon" />
                        <div wire:loading.remove wire:target="applyCoupon">
                            {{ __('product.apply') }}
                        </div>
                    </x-button.primary>
                    @else
                    <div class="flex justify-between items-center w-full">
                        <h4 class="text-center w-full">{{ $coupon->code }}</h4>
                        <x-button.secondary wire:click="removeCoupon" class="h-fit !w-fit">
                            {{ __('product.remove') }}
                        </x-button.secondary>
                    </div>
                    @endif
                </div>
                <div class="font-semibold flex justify-between">
                    <h4>{{ __('invoices.subtotal') }}:</h4> {{ $total->format($total->subtotal) }}
                </div>
                @if ($total->tax > 0)
                <div class="font-semibold flex justify-between">
                    <h4>{{ \App\Classes\Settings::tax()->name }} ({{ \App\Classes\Settings::tax()->rate }}%):</h4> {{ $total->format($total->tax) }}
                </div>
                @endif
                <div class="text-lg font-semibold flex justify-between mt-1">
                    <h4>{{ __('invoices.total') }}:</h4> {{ $total->format($total->total) }}
                </div>

                <div class="flex flex-col gap-2 w-full col-span-1">
                    @if(config('settings.tos'))
                    <x-form.checkbox wire:model="tos" name="tos">
                        {{ __('product.tos') }}
                        <a href="{{ config('settings.tos') }}" target="_blank" class="text-primary hover:text-primary/80">
                            {{ __('product.tos_link') }}
                        </a>
                    </x-form.checkbox>
                    @endif

                    <div class="flex flex-row justify-end gap-2">
                        <x-button.primary wire:click="checkout" class="h-fit idc-cart-checkout" wire:loading.attr="disabled">
                            <x-loading target="checkout" />
                            <div wire:loading.remove wire:target="checkout">
                                {{ __('product.checkout') }}
                            </div>
                        </x-button.primary>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

</div>

@include('brand.cart-styles')
