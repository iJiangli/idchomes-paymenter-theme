@php
    $client = Auth::user();
    $activeCount = $client->services()->where('status', 'active')->count();
    $serviceRows = $client->services()->with(['product.category', 'plan'])->where('status', '!=', 'cancelled')->latest()->limit(5)->get();
    $pendingQuery = $client->invoices()->where('status', 'pending');
    $pendingCount = (clone $pendingQuery)->count();
    $overdueCount = (clone $pendingQuery)->whereDate('due_at', '<', today())->count();
    $invoiceRows = (clone $pendingQuery)->with(['currency', 'items', 'transactions', 'snapshot'])->orderBy('due_at')->limit(3)->get();
    $ticketsEnabled = !config('settings.tickets_disabled', false);
    $ticketCount = $ticketsEnabled ? $client->tickets()->where('status', '!=', 'closed')->count() : 0;
    $ticketRows = $ticketsEnabled ? $client->tickets()->where('status', '!=', 'closed')->latest()->limit(3)->get() : collect();
    $credits = config('settings.credits_enabled', false) ? $client->credits()->with('currency')->get() : collect();
    $announcementRows = collect(); $announcementCount = 0;
    $announcementModel = 'Paymenter\\Extensions\\Others\\Announcements\\Models\\Announcement';
    if (Route::has('announcements.index') && class_exists($announcementModel)) {
        $announcementQuery = $announcementModel::where('is_active', true)->where('published_at', '<=', now());
        $announcementCount = (clone $announcementQuery)->count();
        $announcementRows = $announcementQuery->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get();
    }
@endphp
<div class="idc-dashboard-v2">
    <header class="idc-v2-hero"><div class="idc-v2-container"><h1>{{ __('idcdash.title') }}</h1><nav class="idc-v2-breadcrumb" aria-label="{{ __('idcdash.breadcrumb_label') }}"><a href="{{ route('home') }}" wire:navigate>{{ __('idcdash.portal') }}</a><span aria-hidden="true">/</span><a href="{{ route('dashboard') }}" wire:navigate aria-current="page">{{ __('idcdash.client_center') }}</a></nav></div></header>
    <div class="idc-v2-container idc-v2-body">
        <aside class="idc-v2-account" aria-label="{{ __('idcdash.account') }}">
            @if(config('settings.credits_enabled', false))
            <h2 class="idc-v2-side-heading">{{ __('idcdash.balance') }}</h2>
            <section class="idc-v2-card idc-v2-balance"><small>{{ __('idcdash.available') }}</small>
                @forelse($credits as $credit)<strong>{{ $credit->formattedAmount }}</strong>@empty<strong>—</strong><small>{{ __('idcdash.no_credit') }}</small>@endforelse
                <a href="{{ route('account.credits') }}" wire:navigate>{{ __('idcdash.view_balance') }} <span aria-hidden="true">›</span></a>
            </section>
            @endif
            <section class="idc-v2-card idc-v2-profile"><div class="idc-v2-profile-heading"><span class="idc-v2-avatar" x-data="{ failed: false }"><img src="{{ $client->avatar }}" alt="" width="56" height="56" x-show="!failed" x-on:error="failed = true" style="width:56px;height:56px;border-radius:50%;object-fit:cover"><span x-cloak x-show="failed" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim((string) $client->first_name), 0, 1, 'UTF-8') . mb_substr(trim((string) $client->last_name), 0, 1, 'UTF-8'), 'UTF-8') ?: mb_substr((string) $client->name, 0, 1, 'UTF-8') }}</span></span><div><strong>{{ $client->name }}</strong><small>{{ __('idcdash.client_id', ['id'=>$client->id]) }}</small></div></div><a class="idc-v2-button idc-v2-soft" href="{{ route('account') }}" wire:navigate>{{ __('idcdash.account_settings') }}</a><div class="idc-v2-logout"><livewire:auth.logout /></div></section>
            <nav class="idc-v2-card idc-v2-menu" aria-label="{{ __('idcdash.navigation') }}"><x-navigation.sidebar-links /></nav>
        </aside>
        <div class="idc-v2-workspace">
            @if($pendingCount > 0)
            <div class="idc-v2-alert" role="status" x-data="{ visible: true }" x-show="visible"><x-ri-error-warning-line class="size-5" /><p>{{ __('idcdash.invoice_notice', ['count'=>$pendingCount,'overdue'=>$overdueCount]) }}</p><div class="idc-v2-alert-actions"><a class="idc-v2-alert-link" href="{{ route('invoices') }}" wire:navigate aria-label="{{ __('idcdash.view_invoices') }}" title="{{ __('idcdash.view_invoices') }}"><x-ri-wallet-3-line class="size-5" /><span>{{ __('idcdash.view_invoices') }}</span></a><button type="button" class="idc-v2-alert-close" @click="visible = false" aria-label="{{ __('idcdash.dismiss_notice') }}" title="{{ __('idcdash.dismiss_notice') }}"><x-ri-close-line class="size-5" /></button></div></div>
            @endif
            <div class="idc-v2-stats">
                <a class="idc-v2-card idc-v2-stat" href="{{ route('services') }}" wire:navigate><x-ri-archive-stack-line class="size-6" /><strong>{{ $activeCount }}</strong><span>{{ __('idcdash.active_services') }}</span></a>
                <a class="idc-v2-card idc-v2-stat" href="{{ route('invoices') }}" wire:navigate><x-ri-receipt-line class="size-6" /><strong>{{ $pendingCount }}</strong><span>{{ __('idcdash.pending_invoices') }}</span></a>
                @if($ticketsEnabled)<a class="idc-v2-card idc-v2-stat" href="{{ route('tickets') }}" wire:navigate><x-ri-customer-service-line class="size-6" /><strong>{{ $ticketCount }}</strong><span>{{ __('idcdash.open_tickets') }}</span></a>@endif
                <a class="idc-v2-card idc-v2-stat" href="#idc-v2-announcements"><x-ri-megaphone-line class="size-6" /><strong>{{ $announcementCount }}</strong><span>{{ __('idcdash.announcements') }}</span></a>
            </div>
            <section class="idc-v2-card idc-v2-services"><div class="idc-v2-card-heading"><h2>{{ __('idcdash.my_services') }}</h2><a href="{{ route('services') }}" wire:navigate>{{ __('idcdash.view_all') }} ›</a></div>
                @forelse($serviceRows as $service)
                <div class="idc-v2-row"><div class="idc-v2-row-content"><strong>{{ $service->label }}</strong><small>{{ $service->product?->name }}@if($service->expires_at) · {{ __('services.renews_on') }} {{ $service->expires_at->format('Y-m-d') }}@endif</small></div><span class="idc-v2-status {{ $service->status === 'active' ? 'idc-v2-status-active' : 'idc-v2-status-pending' }}">{{ __('services.statuses.' . $service->status) }}</span><a class="idc-v2-button" href="{{ route('services.show', $service) }}" wire:navigate>{{ __('idcdash.manage') }}</a></div>
                @empty
                <div class="idc-v2-empty"><x-ri-archive-stack-line class="size-8" /><p>{{ __('idcdash.no_services') }}</p><a class="idc-v2-button idc-v2-primary" href="{{ route('home') }}" wire:navigate>{{ __('idcdash.browse') }}</a></div>
                @endforelse
            </section>
            <div class="idc-v2-bottom">
                <section class="idc-v2-card"><div class="idc-v2-card-heading"><h2>{{ __('idcdash.todos') }}</h2></div>
                    @foreach($invoiceRows as $invoice)
                    <div class="idc-v2-row"><x-ri-receipt-line class="size-5" /><div class="idc-v2-row-content"><strong>{{ __('idcdash.invoice_id', ['id'=>$invoice->number ?: $invoice->id]) }} <span class="idc-v2-status idc-v2-status-pending">{{ $invoice->due_at && $invoice->due_at->lt(today()) ? __('idcdash.overdue') : __('idcdash.pending') }}</span></strong><small>{{ $invoice->formattedRemaining }}@if($invoice->due_at) · {{ __('idcdash.due') }} {{ $invoice->due_at->format('Y-m-d') }}@endif</small></div><a href="{{ route('invoices.show',$invoice) }}" wire:navigate>{{ __('idcdash.view_invoice') }} ›</a></div>
                    @endforeach
                    @foreach($ticketRows as $ticket)
                    <div class="idc-v2-row"><x-ri-customer-service-line class="size-5" /><div class="idc-v2-row-content"><strong>{{ $ticket->subject }}</strong><small>{{ __('idcdash.ticket_id',['id'=>$ticket->id]) }} · {{ $ticket->updated_at?->diffForHumans() }}</small></div><a href="{{ route('tickets.show',$ticket) }}" wire:navigate>{{ __('idcdash.view') }} ›</a></div>
                    @endforeach
                    @if($invoiceRows->isEmpty() && $ticketRows->isEmpty())<div class="idc-v2-empty"><x-ri-checkbox-circle-line class="size-7" /><p>{{ __('idcdash.no_todos') }}</p></div>@endif
                </section>
                <section class="idc-v2-card" id="idc-v2-announcements"><div class="idc-v2-card-heading"><h2>{{ __('idcdash.latest_news') }}</h2>@if($announcementCount > 0)<a href="{{ route('announcements.index') }}" wire:navigate>{{ __('idcdash.view_all') }} ›</a>@endif</div>
                    @forelse($announcementRows as $announcement)<a class="idc-v2-row idc-v2-news-row" href="{{ route('announcements.show',$announcement) }}" wire:navigate><x-ri-megaphone-line class="size-5" /><div class="idc-v2-row-content"><strong>{{ $announcement->title }}</strong><small>{{ $announcement->published_at->format('Y-m-d') }}</small></div></a>@empty<div class="idc-v2-empty"><p>{{ __('idcdash.no_news') }}</p></div>@endforelse
                </section>
            </div>
            @foreach(\App\Helpers\EventHelper::itemEvent('pages.dashboard', []) as $widget)
                @if(isset($widget['view']) && !($widget['view'] instanceof \Illuminate\Contracts\View\View && $widget['view']->name() === 'announcements::widget'))
                    <div class="idc-v2-extension">{!! $widget['view'] !!}</div>
                @endif
            @endforeach
        </div>
    </div>
</div>
