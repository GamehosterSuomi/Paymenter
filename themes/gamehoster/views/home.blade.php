<div>
    <div class="flex flex-col gap-6">
        <div class="gh-hero w-full border-b border-neutral">
            <div class="container py-12 sm:py-18 lg:py-24">
                <article class="prose gh-prose max-w-[65ch]">
                    {!! Str::markdown(theme('home_page_text', '# Gamehoster'), [
                    'allow_unsafe_links' => false,
                    'renderer' => [
                    'soft_break' => "<br>"
                    ]]) !!}
                </article>
            </div>
        </div>

        <div class="container flex flex-col gap-5 py-4 sm:py-8">

            <h2 class="text-xl font-semibold">{{ __('services.services') }}</h2>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                <div class="gh-card gh-catalog-card">
                    @if(theme('small_images', false))
                    <div class="flex gap-x-3 items-center">
                        @endif
                        @if ($category->image)
                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}"
                            class="rounded-lg {{ theme('small_images', false) ? 'size-14 shrink-0 object-cover' : 'aspect-video w-full object-cover object-center' }}">
                        @endif
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-semibold">{{ $category->name }}</h3>
                        </div>
                        @if(theme('small_images', false))
                    </div>
                    @endif
                    @if(theme('show_category_description', true))
                    <article class="prose gh-prose prose-sm">
                        {!! $category->description !!}
                    </article>
                    @endif
                    <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="gh-action gh-primary mt-auto self-start">
                        {{ __('common.button.view_all') }}
                        <x-ri-arrow-right-line class="size-5 rtl:rotate-180" aria-hidden="true" />
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    {!! hook('pages.home') !!}
</div>
