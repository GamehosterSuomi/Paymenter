<button 
    {{ $attributes->merge(['class' => 'gh-action gh-primary w-full']) }}>
    @if (isset($type) && $type === 'submit')
        <div role="status" wire:loading {{ $attributes->only('wire:target') }}>
            <x-ri-loader-5-fill aria-hidden="true" class="size-6 me-2 fill-background animate-spin" />
            <span class="sr-only">{{ __('common.loading') }}</span>
        </div>
        <div wire:loading.remove {{ $attributes->only('wire:target') }}>
            {{ $slot }}
        </div>
    @else
        {{ $slot }}
    @endif
</button>
