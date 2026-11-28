<div class="idc-auth idc-auth--request">
    @include('auth.idc-style')
    <a class="idc-auth-logo" href="{{ route('home') }}" wire:navigate>
        @include('brand.logo')
    </a>
<form class="idc-auth-card"
    wire:submit="submit" id="reset">
    <h1 class="text-2xl text-center mt-6">{{ __('auth.reset_password') }} </h1>
    <p class="idc-auth-intro">{{ __('idchomes.ui_41') }}</p>
    <x-form.input name="email" type="email" autocomplete="email"  :label="__('general.input.email')" :placeholder="__('general.input.email_placeholder')" wire:model="email" required />

    <x-captcha :form="'reset'" />

    <x-button.primary class="w-full" type="submit">{{ __('auth.reset_password') }}</x-button.primary>
@unless(config('settings.registration_disabled', false))
    <div class="idc-auth-card-footer">{{ __('auth.dont_have_account') }}
        <a href="{{ route('register') }}" wire:navigate>{{ __('auth.sign_up') }}</a>
    </div>
    @endunless
</form>
    <div class="idc-auth-locale"><livewire:components.locale-switch /></div>
</div>
