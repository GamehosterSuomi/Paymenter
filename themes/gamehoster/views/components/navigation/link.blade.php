@props(['href', 'spa' => true])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'gh-nav-link gh-nav-link flex flex-row items-center p-3 gap-2 text-sm font-semibold text-wrap ' . ($href === request()->url() ? 'gh-active-link' : 'text-base hover:text-base/80')]) }} @if($href === request()->url()) aria-current="page" @endif @if($href === request()->url()) aria-current="page" @endif @if($spa) wire:navigate @endif>
    {{ $slot }}
</a>