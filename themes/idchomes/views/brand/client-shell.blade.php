@php
 $client=Auth::user();
 $credits=config('settings.credits_enabled',false)?$client->credits()->with('currency')->get():collect();
 $section=request()->segment(1);
 $heading=match($section){'services'=>__('navigation.services'),'invoices'=>__('idcpage.invoices'),'tickets'=>__('navigation.tickets'),'account'=>__('navigation.account'),default=>__('idcdash.client_center')};
 if ($section === 'account') $heading = match(request()->segment(2)) { 'security'=>__('idcpage.security'), 'credits'=>__('idcpage.credits'), 'payment-methods'=>__('idcpage.payment_methods'), 'notifications'=>__('idcpage.notifications'), default=>__('idcpage.profile') };
@endphp
<div class="idc-dashboard-v2 idc-v2-subpage">
 <header class="idc-v2-hero"><div class="idc-v2-container"><h1>{{ $heading }}</h1><nav class="idc-v2-breadcrumb" aria-label="{{ __('idcdash.breadcrumb_label') }}"><a href="{{ route('home') }}" wire:navigate>{{ __('idcdash.portal') }}</a><span aria-hidden="true">/</span><a href="{{ route('dashboard') }}" wire:navigate>{{ __('idcdash.client_center') }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ $heading }}</span></nav></div></header>
 <div class="idc-v2-container idc-v2-body">
<aside class="idc-v2-account idc-v2-navigation-only"><nav class="idc-v2-card idc-v2-menu" aria-label="{{ __('idcdash.navigation') }}"><x-navigation.sidebar-links /></nav></aside>
<div class="idc-v2-workspace idc-v2-page-content">{{ $content }}</div></div></div>