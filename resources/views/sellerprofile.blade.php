{{-- resources/views/seller.blade.php --}}
{{-- Static frontend demo: no controller, no database, no follow/contact logic. --}}

@php
    // STORE DETAILS. Set 'cover' and 'logo' to a URL or asset('images/...'); null shows a placeholder.
    $store = [
        'name'     => 'OLIZE STORE',
        'initials' => 'OS',
        'category' => 'Electronics',
        'location' => 'Kathmandu',
        'rating'   => '4.7',
        'reviews'  => '120',
        'cover'    => null, // asset('images/olize-cover.webp')
        'logo'     => null, // asset('images/olize-logo.webp')
        'followers'=> '1.2k',
        'posts'    => '12',
        'products' => '8',
    ];

    // PRODUCTS. Set 'image' to a URL or asset('images/...'); null shows the icon.
    $products = [
        [
            'name' => 'Nothing Ear', 'category' => 'Electronics', 'price' => 'NRP 23,000', 'rating' => '4.7',
            'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',
            'icon' => 'fa-headphones',
        ],
        [
            'name' => 'Nothing Ear (a)', 'category' => 'Electronics', 'price' => 'NRP 15,500', 'rating' => '4.5',
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/product-thumbnail-pink.png?v=1783318692&width=288&height=288&crop=center',
            'icon' => 'fa-headphones',
        ],
        [
            'name' => 'Nothing Phone (3a)', 'category' => 'Electronics', 'price' => 'NRP 52,000', 'rating' => '4.6',
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0004_Phone-3a-white.png?v=1753757233&width=288&height=288&crop=center',
            'icon' => 'fa-mobile-screen',
        ],
        [
            'name' => 'Headphone (a)', 'category' => 'Electronics', 'price' => 'NRP 48,000', 'rating' => '4.4',
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/headphone-a-yellow-3_4-view-thumbnail.webp?v=1788847557&width=288&height=288&crop=center',
            'icon' => 'fa-headphones-simple',
        ],
        [
            'name' => 'CMF Watch Pro 2', 'category' => 'Electronics', 'price' => 'NRP 11,999', 'rating' => '4.3',
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0037_CMF-Watch-Pro-2-Orange.png?v=1753757183&width=288&height=288&crop=center',
            'icon' => 'fa-clock',
        ],
    ];

    // POSTS. Set 'image' to a URL or asset('images/...'); null shows the icon.
    $posts = [
        [
            'time' => '5 hours ago',
            'text' => 'New arrival: Nothing Ear with 45dB hybrid noise cancellation and up to 40.5 hours of playback with the case. Now available for NRP 23,000.',
            'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',
            'icon' => 'fa-headphones',
        ],
        [
            'time' => '4 days ago',
            'text' => "Back in stock! 🔥 Nothing Phone (3a) in white is available again for NRP 52,000, and the CMF Watch Pro 2 is now NRP 11,999. Limited units, so message us or visit the store in Kathmandu to reserve yours. Delivery available across Nepal. 📦",
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0004_Phone-3a-white.png?v=1753757233&width=288&height=288&crop=center',
            'icon' => 'fa-mobile-screen',
        ],
    ];
@endphp

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Market place</a> /
            <span class="text-(--primary)">{{ $store['name'] }}</span>
        </p>
    </section>

    {{-- Profile header --}}
    <section class="w-full p-4 sm:px-12 sm:py-6">
        <div class="shadow-lg rounded-md overflow-hidden">

            {{-- Cover: fixed height, image fills it --}}
            <div class="h-40 sm:h-56 w-full bg-gray-200 flex items-center justify-center text-gray-400 overflow-hidden">
                <img src="https://cdn2.blanxer.com/682feff88c633f25b4c7ce32/brand_logo/6abf92ae11beda5e794afaa7.webp" alt="">
            </div>

            <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-end gap-4">

                {{-- Avatar: fixed size, logo fills the circle --}}
                <div class="-mt-16 sm:-mt-20 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-(--secondary) text-white border-4 border-white flex items-center justify-center text-3xl font-bold shrink-0 overflow-hidden">
                    @if ($store['logo'])
                        <img src="{{ $store['logo'] }}" alt="{{ $store['name'] }} logo" class="h-full w-full object-cover">
                    @else
                        {{ $store['initials'] }}
                    @endif
                </div>

                {{-- Name and details --}}
                <div class="flex flex-col gap-2 flex-1">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Marketplace Seller</span>
                    <h1 class="font-bold text-2xl sm:text-3xl">{{ $store['name'] }}</h1>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                        <span><i class="fa-solid fa-location-dot"></i> {{ $store['location'] }}</span>
                        <span>|</span>
                        <span><i class="fa-solid fa-star text-(--secondary)"></i> {{ $store['rating'] }} ({{ $store['reviews'] }} reviews)</span>
                        <span>|</span>
                        <span>{{ $store['category'] }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <button type="button" class="border rounded-md px-4 py-2 font-semibold text-white bg-(--secondary) hover:bg-black">Follow</button>
                    <button type="button" class="border rounded-md px-4 py-2 font-semibold text-(--primary) hover:text-white hover:bg-black">Message</button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 border-t text-center">
                <div class="p-4">
                    <h2 class="font-bold text-xl">{{ $store['followers'] }}</h2>
                    <h3 class="text-sm text-gray-500">Followers</h3>
                </div>
                <div class="p-4 border-x">
                    <h2 class="font-bold text-xl">{{ $store['posts'] }}</h2>
                    <h3 class="text-sm text-gray-500">Posts</h3>
                </div>
                <div class="p-4">
                    <h2 class="font-bold text-xl">{{ $store['products'] }}</h2>
                    <h3 class="text-sm text-gray-500">Products</h3>
                </div>
            </div>
        </div>
    </section>

    {{-- Body --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: about and contact --}}
        <aside class="col-span-1 flex flex-col gap-5">

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h2 class="font-bold text-xl">About</h2>
                <p class="text-sm">
                    {{ $store['name'] }} sells premium audio and smart gadgets, including Nothing earbuds,
                    headphones and phones, along with everyday accessories like chargers and power banks.
                </p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h2 class="font-bold text-xl">Shop info</h2>
                <div class="flex flex-col gap-3 text-sm">
                    <span><i class="fa-solid fa-location-dot w-5 text-(--secondary)"></i> Kathmandu, Nepal</span>
                    <span><i class="fa-solid fa-phone w-5 text-(--secondary)"></i> +977 98XXXXXXXX</span>
                    <span><i class="fa-solid fa-envelope w-5 text-(--secondary)"></i> hello@olize.example</span>
                    <span><i class="fa-solid fa-clock w-5 text-(--secondary)"></i> Sun - Fri, 10 AM - 7 PM</span>
                    <span><i class="fa-solid fa-truck w-5 text-(--secondary)"></i> Delivery across Nepal</span>
                </div>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </aside>

        {{-- Right: products, posts, reviews --}}
        <div class="lg:col-span-2 flex flex-col gap-8">

            {{-- Products --}}
            <div class="flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <h1 class="font-bold text-2xl">Products</h1>
                    <a href="#" class="font-semibold text-(--secondary) hover:text-black">View all</a>
                </div>

                <div class="grid grid-cols-2 xl:grid-cols-3 gap-3">
                    @foreach ($products as $product)
                        <div class="shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">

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
                                <h2 class="text-sm">Location: {{ $store['location'] }}</h2>
                                <div class="flex justify-between items-center">
                                    <h2 class="font-bold">{{ $product['price'] }}</h2>
                                    <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $product['rating'] }}</span>
                                </div>
                                <a href="{{ route('product') }}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Posts --}}
            <div class="flex flex-col gap-4">
                <h1 class="font-bold text-2xl">Latest posts</h1>

                @foreach ($posts as $post)
                    <div class="shadow-lg rounded-md">
                        <div class="flex items-center gap-2 m-3 px-3">
                            <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold overflow-hidden shrink-0">
                                @if ($store['logo'])
                                    <img src="{{ $store['logo'] }}" alt="" class="h-full w-full object-cover">
                                @else
                                    {{ $store['initials'] }}
                                @endif
                            </div>
                            <div>
                                <h2 class="font-semibold">{{ $store['name'] }}</h2>
                                <h2 class="text-sm text-gray-500">{{ $post['time'] }}</h2>
                            </div>
                        </div>
                        <div class="p-3 flex flex-col gap-3">
                            <h3>{{ $post['text'] }}</h3>

                            {{-- Fixed post image box --}}
                            <div class="h-64 w-full rounded-md bg-gray-100 flex items-center justify-center text-gray-300 overflow-hidden">
                                @if ($post['image'])
                                    <img src="{{ $post['image'] }}" alt="" class="h-full w-full object-contain">
                                @else
                                    <i class="fa-solid {{ $post['icon'] }} text-6xl"></i>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-5 px-5 pb-4 text-sm text-gray-500">
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Reviews (sample content: replace with real reviews) --}}
            <div class="flex flex-col gap-4">
                <h1 class="font-bold text-2xl">Customer reviews</h1>
                <h2 class="text-gray-500 -mt-3">{{ $store['rating'] }} out of 5 from {{ $store['reviews'] }} reviews</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">A</div>
                            <div>
                                <h3 class="font-semibold">Anita S.</h3>
                                <span class="text-sm text-(--secondary)">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </span>
                            </div>
                        </div>
                        <p class="text-sm">Genuine product, well packed and delivered on time. The seller answered all my questions.</p>
                    </div>

                    <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">R</div>
                            <div>
                                <h3 class="font-semibold">Rajan K.</h3>
                                <span class="text-sm text-(--secondary)">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                </span>
                            </div>
                        </div>
                        <p class="text-sm">Good service and the earbuds work perfectly. Would buy from here again.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seller call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">Sell your products on Reach Network.</h1>
                <h2 class="text-white">Create a seller account and reach customers across Nepal.</h2>
            </div>
            <form action="" class="p-4 items-center flex">
                <button class="border p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
