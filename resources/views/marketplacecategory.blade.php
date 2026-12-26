{{-- resources/views/earbuds-audio.blade.php --}}
{{-- Static frontend demo: no controller, no database. Edit the data block below. --}}

@php
    // PAGE TEXT
    $category    = 'Electronics';
    $title       = 'Earbuds & audio';
    $description = 'Earbuds, headphones and speakers from local sellers on Reach Network.';

    // TYPE TILES. 'label' must match a product's 'type' for the filter to work.
    // Set 'image' to a URL or asset('images/...'); null shows the icon.
    $types = [
        ['label' => 'Earbuds',    'icon' => 'fa-ear-listen',  'image' => null],
        ['label' => 'Headphones', 'icon' => 'fa-headphones',  'image' => null],

    ];

    // PRODUCTS. Copy one block to add a product.
    // The "Sample" items are placeholders: replace them with real products.
    $products = [
        [
            'type' => 'Earbuds', 'name' => 'Nothing Ear', 'seller' => 'OLIZE STORE', 'location' => 'Kathmandu',
            'price' => 'NRP 23,000', 'rating' => '4.7', 'url' => route('product'),
            'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',
        ],
        [
            'type' => 'Headphones', 'name' => 'Nothing Ear (a)', 'seller' => 'OLIZE STORE', 'location' => 'Kathmandu',
            'price' => 'NRP 15,500', 'rating' => '4.5', 'url' => '#', 'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/product-thumbnail-pink.png?v=1783318692&width=288&height=288&crop=center',
        ],
        [
            'type' => 'Speakers', 'name' => 'SONY ULT FIELD 5 Wireless Portable Speaker', 'seller' => 'OLIZE STORE', 'location' => 'Kathmandu',
            'price' => 'NRP 48,800', 'rating' => '4.0', 'url' => '#', 'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-sony-ult-field-5-wireless-portable-speaker-or-black-4516.webp',
        ],
        [
            'type' => 'Microphones', 'name' => 'MAONO PD200W Wireless Dynamic Microphone', 'seller' => 'OLIZE STORE', 'location' => 'Kathmandu',
            'price' => 'NRP 19,999', 'rating' => '4.5', 'url' => '#', 'image' => 'https://d1ini6dz8s87i5.cloudfront.net/uploads/682feff88c633f25b4c7ce32/product_image-maono-pd200w-wireless-dynamic-microphone-or-white-2416.webp',
        ],
    ];

    // Icon shown when a product has no image
    $icons = array_column($types, 'icon', 'label');
@endphp

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-(--secondary)">Home</a> /
            <a href="{{ route('marketplace') }}" class="hover:text-(--secondary)">Market place</a> /
            {{ $category }} / {{ $title }}
        </p>
        <h1 class="font-bold text-2xl">{{ $title }}</h1>
        <p class="text-gray-500">{{ $description }}</p>
    </section>

    {{-- Type tiles (click to filter) --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <h2 class="font-bold text-2xl">Shop by type</h2>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach ($types as $type)
                <button type="button" data-filter="{{ $type['label'] }}" aria-pressed="false"
                        class="flex flex-col gap-1 text-left cursor-pointer rounded-lg p-2 shadow-lg bg-white aria-pressed:ring-2 aria-pressed:ring-(--secondary)">
                    <span class="h-24 w-full rounded-md bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden">
                        @if ($type['image'])
                            <img src="{{ $type['image'] }}" alt="" class="h-full w-full object-cover">
                        @else
                            <i class="fa-solid {{ $type['icon'] }} text-3xl"></i>
                        @endif
                    </span>
                    <span class="text-sm font-semibold">{{ $type['label'] }}</span>
                </button>
            @endforeach
        </div>
    </section>

    {{-- Products --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl">All products</h2>
            <button type="button" id="show-all" class="font-semibold cursor-pointer text-(--secondary) hover:text-black">Show all</button>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($products as $product)
                <div data-type="{{ $product['type'] }}" class="flex flex-col shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-48 w-full flex items-center justify-center p-3">
                        @if ($product['image'])
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-contain">
                        @else
                            <i class="fa-solid {{ $icons[$product['type']] ?? 'fa-box' }} text-5xl text-gray-300"></i>
                        @endif
                        <button type="button" aria-label="Add to wishlist"
                                class="absolute top-1 right-1 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>

                    <div class="flex flex-1 flex-col gap-3">
                        <span class="self-start bg-(--secondary)/30 px-2 rounded-xl font-bold text-sm text-(--secondary)">{{ $product['type'] }}</span>
                        <h3 class="font-bold">{{ $product['name'] }}</h3>
                        <p class="text-sm">{{ $product['seller'] }}</p>
                        <p class="text-sm text-gray-500"><i class="fa-solid fa-location-dot"></i> {{ $product['location'] }}</p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold">{{ $product['price'] }}</span>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $product['rating'] }}</span>
                        </div>
                        <a href="{{ $product['url'] }}" class="mt-auto text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                    </div>
                </div>
            @endforeach
        </div>

        <p id="no-products" class="hidden text-gray-500">No products of this type yet. Choose "Show all" to see everything.</p>
    </section>

    <script>
        (() => {
            const buttons = document.querySelectorAll('[data-filter]');
            const cards = document.querySelectorAll('[data-type]');
            const empty = document.getElementById('no-products');

            function filter(type) {
                let shown = 0;
                cards.forEach(card => {
                    const match = !type || card.dataset.type === type;
                    card.classList.toggle('hidden', !match);
                    if (match) shown++;
                });
                buttons.forEach(b => b.setAttribute('aria-pressed', b.dataset.filter === type));
                empty.classList.toggle('hidden', shown > 0);
            }

            buttons.forEach(b => b.addEventListener('click', () => filter(b.dataset.filter)));
            document.getElementById('show-all').addEventListener('click', () => filter(null));
        })();
    </script>

</x-frontend-layout>
