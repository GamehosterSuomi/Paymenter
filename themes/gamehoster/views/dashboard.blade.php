<div class="container gh-page">
    <x-navigation.breadcrumb />
    <p class="mt-3 max-w-[65ch] text-muted">
        {{ __('dashboard.dashboard_description') }}
    </p>

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-2">

        <div class="grid min-w-0 items-start gap-5">
            <!-- Active Services -->
            <section class="gh-card min-w-0 p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="gh-icon rounded-lg p-2">
                            <x-ri-archive-stack-fill class="size-5" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.active_services') }}</h2>
                    </div>
                    <span class="gh-count">
                        {{ Auth::user()->services()->where('status', 'active')->count() }}
                    </span>
                </div>
                <div class="mb-3 space-y-3">
                    <livewire:services.widget status="active" />
                </div>
                <x-navigation.link class="gh-section-link justify-center"
                    :href="route('services')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5" />
                </x-navigation.link>
            </section>

            <!-- Open Tickets -->
            @if(!config('settings.tickets_disabled', false))
            <section class="gh-card min-w-0 p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="gh-icon rounded-lg p-2">
                            <x-ri-customer-service-fill class="size-5" />

                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.open_tickets') }}</h2>
                        <a href="{{ route('tickets.create') }}" wire:navigate>
                            <x-ri-add-fill class="size-5 h-5" />
                        </a>
                    </div>
                    <span class="gh-count">
                        {{ Auth::user()->tickets()->where('status', '!=', 'closed')->count() }}
                    </span>
                </div>
                <div class="mb-3 space-y-3">
                    <livewire:tickets.widget />
                </div>
                <x-navigation.link class="gh-section-link justify-center"
                    :href="route('tickets')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5 h-5" />
                </x-navigation.link>
            </section>
            @endif
        </div>

        <div class="grid min-w-0 items-start gap-5">
            <!-- Unpaid Invoices -->
            <section class="gh-card min-w-0 p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="gh-icon rounded-lg p-2">
                            <x-ri-receipt-fill class="size-5" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.unpaid_invoices') }}</h2>
                    </div>
                    <span class="gh-count">
                        {{ Auth::user()->invoices()->where('status', 'pending')->count() }}
                    </span>
                </div>
                <div class="mb-3 space-y-3">
                    <livewire:invoices.widget :limit="3" />
                </div>
                <x-navigation.link class="gh-section-link justify-center"
                    :href="route('invoices')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5 h-5" />
                </x-navigation.link>
            </section>
            {!! hook('pages.dashboard') !!}
        </div>
    </div>
</div>
