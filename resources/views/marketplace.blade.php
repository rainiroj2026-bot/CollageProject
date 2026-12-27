{{-- resources/views/marketplace.blade.php --}}
{{-- Static frontend demo: no controller, no database, no filters. --}}

@php
    // CATEGORIES. Each card shows up to 4 sub-categories as small tiles.
    // Set a sub-category 'image' to a URL or asset('images/...'); null shows the icon.
    $categories = [
        [
            'name' => 'Electronics', 'link' => route('airbuds'),
            'items' => [
                ['label' => 'Earbuds & audio', 'icon' => 'fa-headphones',   'image' => 'https://tse3.mm.bing.net/th/id/OIP.1rjL8_OVYpTvKVjq3ov8sQHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'],
                ['label' => 'Phones',          'icon' => 'fa-mobile-screen', 'image' => 'https://th.bing.com/th?id=OIF.1ROsnpNKprhEA%2buEZrqLzQ&w=198&h=255&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Watches',         'icon' => 'fa-clock',         'image' => 'https://th.bing.com/th/id/OIF.0nx6HA4UtpW3IUuWr93OXA?w=193&h=193&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Accessories',     'icon' => 'fa-plug',          'image' => 'https://th.bing.com/th/id/OIP.p1MLW42eFASsruzb2wX6HgHaEK?w=297&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
            ],
        ],
        [
            'name' => 'Clothing', 'link' => '#clothing',
            'items' => [
                ['label' => 'Jackets',  'icon' => 'fa-vest',          'image' => 'https://th.bing.com/th/id/OIP.PF-OmR9lT_Him1BlLe6x2gHaHa?w=197&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'T-shirts', 'icon' => 'fa-shirt',         'image' => 'https://th.bing.com/th/id/OIP.6ylk-Cbr8HG_gxSq0C0_cAHaJo?w=135&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Shoes',    'icon' => 'fa-shoe-prints',   'image' => 'https://th.bing.com/th/id/OIF.3nonEysinCj00g5mzfLyMw?w=198&h=164&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Caps',     'icon' => 'fa-hat-cowboy',    'image' => 'https://th.bing.com/th/id/OIP.YgRneNuj686mID_eEjyvhwHaHa?w=170&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
            ],
        ],
        [
            'name' => 'Beauty & care', 'link' => '#beauty-care',
            'items' => [
                ['label' => 'Skincare',  'icon' => 'fa-pump-soap',   'image' => 'https://th.bing.com/th/id/OIP.7s-45LqqKVBoCD6NOT7TiwHaDt?w=339&h=175&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Face masks', 'icon' => 'fa-face-smile',  'image' => 'https://th.bing.com/th?q=Face+Mask+for+Skin&w=120&h=120&c=1&rs=1&qlt=70&r=0&o=7&cb=1&dpr=1.5&pid=InlineBlock&rm=3&mkt=en-GB&cc=GB&setlang=en&adlt=strict&t=1&mw=247'],
                ['label' => 'Hair care', 'icon' => 'fa-scissors',    'image' => 'https://th.bing.com/th/id/OIP.IFOMwys6BoY6CuQ9jBiT8gHaHa?w=162&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Perfume',   'icon' => 'fa-spray-can',   'image' => 'https://th.bing.com/th/id/OIP.Ywko9YCgvwp7cgkQ-bn5JgHaHa?w=192&h=192&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
            ],
        ],
        [
            'name' => 'Home & kitchen', 'link' => '#home-kitchen',
            'items' => [
                ['label' => 'Appliances', 'icon' => 'fa-blender',     'image' => 'https://th.bing.com/th/id/OIP.ciqd08q1cPZ4unjlOYtE0gHaEf?w=260&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Cookware',   'icon' => 'fa-kitchen-set', 'image' => 'https://th.bing.com/th/id/OIP.RP-7PxPLCZFrnfl0518gAQHaE8?w=300&h=200&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Decor',      'icon' => 'fa-couch',       'image' => 'https://th.bing.com/th/id/OIP.OHTqIXjMVVHWt6C-UwezQAHaJl?w=198&h=257&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
                ['label' => 'Lighting',   'icon' => 'fa-lightbulb',   'image' => 'https://th.bing.com/th/id/OIP.PJnp--XjmSzC993hWFJHRgHaHa?w=195&h=195&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3'],
            ],
        ],
        [
            'name' => 'Toys & kids', 'link' => '#toys-kids',
            'items' => [
                ['label' => 'Toys',        'icon' => 'fa-puzzle-piece', 'image' => null],
                ['label' => 'Baby care',   'icon' => 'fa-baby',         'image' => null],
                ['label' => 'School',      'icon' => 'fa-backpack',     'image' => null],
                ['label' => 'Games',       'icon' => 'fa-gamepad',      'image' => null],
            ],
        ],
        [
            'name' => 'Sports & outdoors', 'link' => '#sports-outdoors',
            'items' => [
                ['label' => 'Fitness',  'icon' => 'fa-dumbbell',   'image' => null],
                ['label' => 'Cycling',  'icon' => 'fa-bicycle',    'image' => null],
                ['label' => 'Trekking', 'icon' => 'fa-person-hiking', 'image' => null],
                ['label' => 'Camping',  'icon' => 'fa-campground', 'image' => null],
            ],
        ],
        [
            'name' => 'Groceries', 'link' => '#groceries',
            'items' => [
                ['label' => 'Tea & coffee', 'icon' => 'fa-mug-hot',      'image' => null],
                ['label' => 'Snacks',       'icon' => 'fa-cookie-bite',  'image' => null],
                ['label' => 'Spices',       'icon' => 'fa-pepper-hot',   'image' => null],
                ['label' => 'Fresh',        'icon' => 'fa-apple-whole',  'image' => null],
            ],
        ],
        [
            'name' => 'Books & stationery', 'link' => '#books-stationery',
            'items' => [
                ['label' => 'Books',      'icon' => 'fa-book',       'image' => null],
                ['label' => 'Notebooks',  'icon' => 'fa-note-sticky', 'image' => null],
                ['label' => 'Pens',       'icon' => 'fa-pen',        'image' => null],
                ['label' => 'Art supplies', 'icon' => 'fa-palette',   'image' => null],
            ],
        ],
        [
            'name' => 'Delivery & Parcel', 'link' => '#delivery-parcel',
            'items' => [
                ['label' => 'Same-day delivery', 'icon' => 'fa-truck-fast',      'image' => null],
                ['label' => 'Parcel pickup',     'icon' => 'fa-box',             'image' => null],
                ['label' => 'Courier',           'icon' => 'fa-motorcycle',      'image' => null],
                ['label' => 'Cargo & freight',   'icon' => 'fa-boxes-stacked',   'image' => null],
            ],
        ],
    ];

    // PRODUCTS. Set 'image' to a URL or asset('images/...'); null shows the icon.
    $products = [
        [
            'category' => 'Electronics', 'name' => 'Nothing Ear', 'seller' => 'OLIZE STORE',
            'price' => 'NRP 23,000', 'rating' => '4.7', 'icon' => 'fa-headphones',
            'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',
        ],
        [
            'category' => 'Clothing', 'name' => 'HUBA Neuroline Jacket - Grey', 'seller' => 'HUBA',
            'price' => 'NRP 4,100', 'rating' => '4.7', 'icon' => 'fa-vest',
            'image' => 'https://static.wixstatic.com/media/0634c1_adc3cd1184104650b2b242260be306a8~mv2.jpg/v1/fill/w_884,h_1104,fp_0.50_0.50,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/file.jpg',
        ],
        [
            'category' => 'Beauty & care', 'name' => 'Sea Ya! Pores Glacial Marine Clay Mask', 'seller' => 'LALI',
            'price' => 'NRP 1,500', 'rating' => '4.7', 'icon' => 'fa-pump-soap',
            'image' => 'https://api.laliformulations.com/media/products/IMG_8066.webp',
        ],
        [
            'category' => 'Home & kitchen', 'name' => 'LG 28L NeoChef™ Microwave Oven with Diet Fry™', 'seller' => 'LG',
            'price' => 'NRP 45,000', 'rating' => '4.7', 'icon' => 'fa-blender',
            'image' => 'https://www.lg.com/np/images/microwave-ovens/md07541014/N01_medium01.jpg',
        ],
    ];
@endphp

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-(--secondary)">Home</a> / Market place
        </p>
        <h1 class="font-bold text-2xl">Market place</h1>
        <h2 class="text-gray-500">Shop products from local sellers on Service Network.</h2>
    </section>

    {{-- Shop by category --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Shop by category</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($categories as $category)
                <div class="shadow-lg rounded-md p-4 flex flex-col gap-3 bg-white">
                    <h2 class="font-bold text-lg">{{ $category['name'] }}</h2>

                    {{-- 2 x 2 sub-category tiles: every tile is the same size --}}
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($category['items'] as $item)
                            <a href="{{ $category['link'] }}" class="flex flex-col gap-1 group">
                                <div class="h-24 w-full rounded-md bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden group-hover:text-(--secondary)">
                                    @if ($item['image'])
                                        <img src="{{ $item['image'] }}" alt="{{ $item['label'] }}" class="h-full w-full object-cover">
                                    @else
                                        <i class="fa-solid {{ $item['icon'] }} text-3xl"></i>
                                    @endif
                                </div>
                                <span class="text-sm group-hover:text-(--secondary)">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <a href="{{ $category['link'] }}" class="mt-auto font-semibold text-(--secondary) hover:text-black">Shop all {{ strtolower($category['name']) }}</a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Products --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h1 class="font-bold text-2xl">Featured products</h1>
            <a href="#" class="font-semibold text-(--secondary) hover:text-black">View all</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($products as $product)
                <div id="{{ \Illuminate\Support\Str::slug($product['category']) }}" class="shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">

                    {{-- Fixed image box: every product image is the same size --}}
                    <div class="relative h-48 w-full flex items-center justify-center p-3">
                        @if ($product['image'])
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-contain">
                        @else
                            <i class="fa-solid {{ $product['icon'] }} text-5xl text-gray-300"></i>
                        @endif
                        <button type="button" aria-label="Add to wishlist"
                                class="absolute top-1 right-1 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>

                    <div class="flex flex-col gap-3">
                        <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">{{ $product['category'] }}</span>
                        <h2 class="font-bold">{{ $product['name'] }}</h2>
                        <h2 class="text-sm">{{ $product['seller'] }}</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">{{ $product['price'] }}</h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $product['rating'] }}</span>
                        </div>
                        <a href="{{ route('product') }}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Seller call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">Sell your products on Service Network.</h1>
                <h2 class="text-white">Create a seller account and reach customers across Nepal.</h2>
            </div>
            <form action="" class="p-4 items-center flex">
                <button class="border p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
