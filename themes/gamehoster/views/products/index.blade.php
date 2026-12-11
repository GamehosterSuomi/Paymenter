<div class="container gh-page">
    <div class="grid gap-6 lg:grid-cols-[minmax(12rem,1fr)_minmax(0,3fr)]">
        <div class="flex flex-col gap-2">
            <div class="min-w-0">
                <h1 class="text-3xl font-bold">{{ $category->name }}</h1>
                <article class="prose gh-prose prose-sm">
                    {!! $category->description !!}
                </article>
            </div>
            <div class="gh-card gh-catalog-card">
                @foreach ($categories as $ccategory)
                <!-- List all categories simple under each other -->
                <a href="{{ route('category.show', ['category' => $ccategory->slug]) }}" wire:navigate
                    class="gh-nav-link px-3 py-2 text-sm {{ $category->id == $ccategory->id ? 'gh-active-link font-semibold' : 'hover:text-primary' }}"
                    @if ($category->id == $ccategory->id) aria-current="page" @endif>
                    {{ $ccategory->name }}
                </a>
                @endforeach
            </div>
        </div>
        <div class="flex min-w-0 flex-col gap-6">
            @if (count($childCategories) >= 1)
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($childCategories as $childCategory)
                <div class="gh-card gh-catalog-card">
                    @if(theme('small_images', false))
                    <div class="flex gap-x-3 items-center">
                        @endif
                        @if ($childCategory->image)
                        <img src="{{ Storage::url($childCategory->image) }}" alt="{{ $childCategory->name }}"
                            class="rounded-lg {{ theme('small_images', false) ? 'size-14 shrink-0 object-cover' : 'aspect-video w-full object-cover object-center' }}">
                        @endif
                        <h2 class="text-xl font-bold">{{ $childCategory->name }}</h2>
                        @if(theme('small_images', false))
                    </div>
                    @endif
                    @if(theme('show_category_description', true))
                    <article class="mt-2 prose gh-prose prose-sm">
                        {!! $childCategory->description !!}
                    </article>
                    @endif
                    <a href="{{ route('category.show', ['category' => $childCategory->slug]) }}" wire:navigate class="gh-action gh-primary mt-auto self-start">
                        {{ __('common.button.view') }}
                    </a>
                </div>
                @endforeach
            </div>
            @endif
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                <div class="gh-card gh-catalog-card">
                    @if(theme('small_images', false))
                    <div class="flex gap-x-3 items-center">
                        @endif
                        @if ($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                            class="rounded-lg {{ theme('small_images', false) ? 'size-14 shrink-0 object-cover' : 'aspect-video w-full object-cover object-center' }}">
                        @endif
                        <h2 class="text-xl font-bold">{{ $product->name }}</h2>
                        @if(theme('small_images', false))
                    </div>
                    @endif
                    @if(theme('direct_checkout', false) && $product->description)
                    <article class="prose gh-prose prose-sm">
                        {!! $product->description !!}
                    </article>
                    @endif
                    <h3 class="mt-auto text-lg font-semibold tabular-nums">
                        {{ $product->price()->formatted->price }}
                    </h3>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->stock !== 0 && $product->price()->available && theme('direct_checkout', false))
                        <a href="{{ route('products.checkout', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="gh-action gh-primary grow">
                            {{ __('product.add_to_cart') }}
                        </a>
                        @else
                        <a href="{{ route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="gh-action gh-primary grow">
                            {{ __('common.button.view') }}
                        </a>
                        @if ($product->stock !== 0 && $product->price()->available)
                        <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                            wire:navigate class="gh-action gh-secondary" aria-label="{{ __('product.add_to_cart') }}">
                            <x-ri-shopping-bag-4-fill class="size-6" aria-hidden="true" />
                        </a>
                        @endif
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
