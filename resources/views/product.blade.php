{{-- resources/views/product.blade.php --}}
{{-- Static frontend demo: no controller, no database, no cart logic. --}}

@php
    // ADD YOUR PRODUCT IMAGES HERE. First image is shown by default.
    // Use full URLs or local files, e.g. asset('images/nothing-ear-2.webp')
    $images = [
        'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',

        // asset('images/nothing-ear-3.webp'),
        // asset('images/nothing-ear-4.webp'),
    ];

    // MORE FROM THIS STORE. Set 'image' to a URL, or leave null to show an icon.
    $related = [
        ['name' => 'Nothing Ear (a)',   'price' => 'NRP 15,500', 'rating' => '4.5', 'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/product-thumbnail-pink.png?v=1783318692&width=288&height=288&crop=center'],
        ['name' => 'Nothing Phone (3a)', 'price' => 'NRP 52,000', 'rating' => '4.6', 'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0004_Phone-3a-white.png?v=1753757233&width=288&height=288&crop=center' ],
        ['name' => 'Headphone ( a )',  'price' => 'NRP 48,000', 'rating' => '4.4', 'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/headphone-a-yellow-3_4-view-thumbnail.webp?v=1788847557&width=288&height=288&crop=center', 'icon' => 'fa-headphones-simple'],
        ['name' => 'CMF Watch Pro 2',   'price' => 'NRP 11,999',  'rating' => '4.3', 'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0037_CMF-Watch-Pro-2-Orange.png?v=1753757183&width=288&height=288&crop=center', 'icon' => 'fa-plug'],
    ];
@endphp

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Market place</a> /
            <a href="#" class="hover:text-(--secondary)">Electronics</a> /
            <span class="text-(--primary)">Nothing Ear</span>
        </p>
    </section>

    {{-- Product main --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Gallery --}}
        <div class="flex flex-col gap-3">
            {{-- Main image box: fixed height, image scales inside it --}}
            <div class="h-80 sm:h-96 w-full rounded-md bg-white flex items-center justify-center shadow-lg p-4">
                <img id="mainImage" src="{{ $images[0] }}" alt="Nothing Ear"
                     class="h-full w-full object-contain">
            </div>

            {{-- Thumbnails: one box per image in $images --}}
            <div class="grid grid-cols-4 gap-3">
                @foreach ($images as $i => $img)
                    <button type="button"
                            data-thumb
                            data-src="{{ $img }}"
                            class="h-20 w-full rounded-md bg-white flex items-center justify-center p-1 cursor-pointer border-2 {{ $i === 0 ? 'border-(--secondary)' : 'border-transparent' }} hover:border-(--secondary)">
                        <img src="{{ $img }}" alt="Nothing Ear view {{ $i + 1 }}"
                             class="h-full w-full object-contain">
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Info --}}
        <div class="flex flex-col gap-4">
            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>

            <h1 class="font-bold text-3xl">Nothing Ear</h1>

            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                <span>|</span>
                <span>Sold by <a href="#" class="font-semibold text-(--primary) hover:text-(--secondary)">OLIZE STORE</a></span>
                <span>|</span>
                <span><i class="fa-solid fa-location-dot"></i> Kathmandu</span>
            </div>

            <h2 class="font-bold text-3xl text-(--secondary)">NRP 23,000</h2>

            <p>
                The Nothing Ear delivers a premium audio experience with bold design, enhanced clarity,
                and intelligent features tailored for modern users. Designed for audiophiles and
                minimalists alike, these earbuds combine style, power, and smart functionality in one
                transparent package.
            </p>

            <ul class="flex flex-col gap-2 text-sm">
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Up to 45dB hybrid active noise cancellation</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Hi-Res certified sound with LHDC 5.0</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Up to 8.5 hours playback, 40.5 hours with the case</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> IP54 sweat and splash resistant</li>
            </ul>

            <div class="flex items-center gap-3">
                <label for="qty" class="font-semibold">Quantity</label>
                <input id="qty" type="number" min="1" value="1" class="w-20 border rounded-md px-2 py-1">
                <span class="text-sm text-green-700 font-semibold">In stock</span>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button"
                        class="flex-1 min-w-40 border rounded-md px-4 py-2 font-semibold text-white bg-(--secondary) hover:bg-black">
                    Add to cart
                </button>
                <button type="button"
                        class="flex-1 min-w-40 border rounded-md px-4 py-2 font-semibold text-(--primary) hover:text-white hover:bg-black">
                    Contact seller
                </button>
                <button type="button" aria-label="Add to wishlist"
                        class="w-11 border rounded-md text-(--primary) hover:text-(--secondary)">
                    <i class="fa-regular fa-heart"></i>
                </button>
            </div>

            {{-- Seller card --}}
            <div class="shadow-lg rounded-md p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">OS</div>
                    <div>
                        <h3 class="font-semibold">OLIZE STORE</h3>
                        <h4 class="text-sm text-gray-500">Kathmandu</h4>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{route('sellerprofile')}}" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">View profile</a>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Description and specs --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 flex flex-col gap-3">
            <h1 class="font-bold text-2xl">Description</h1>
            <p>
                The Nothing Ear delivers a premium audio experience with bold design, enhanced clarity,
                and intelligent features tailored for modern users. Designed for audiophiles and
                minimalists alike, these earbuds combine style, power, and smart functionality in one
                transparent package.
            </p>

            <h2 class="font-bold text-lg mt-2">Key Features</h2>
            <ul class="flex flex-col gap-3 text-sm sm:text-base">
                <li><span class="font-semibold">Refined Transparent Design:</span> Featuring the iconic see-through aesthetic with a sleek and balanced form that feels comfortable and looks distinct.</li>
                <li><span class="font-semibold">Hi-Res Certified Sound:</span> Equipped with precision-tuned drivers and LHDC 5.0 support, the earbuds deliver deep bass, crisp mids, and rich highs for a studio-like experience.</li>
                <li><span class="font-semibold">Adaptive Noise Cancellation:</span> Up to 45dB of hybrid active noise cancellation automatically adjusts to your environment, while Transparency Mode keeps you aware when needed.</li>
                <li><span class="font-semibold">Clear Call Quality:</span> Three high-definition microphones on each earbud, combined with AI-powered noise reduction, ensure crystal-clear conversations.</li>
                <li><span class="font-semibold">All-Day Battery Life:</span> Enjoy up to 8.5 hours of playback on a single charge, and up to 40.5 hours with the charging case. Fast charging offers several hours of use in just a few minutes.</li>
                <li><span class="font-semibold">Multipoint Connectivity:</span> Seamlessly switch between two devices, perfect for users juggling phones, laptops, or tablets.</li>
                <li><span class="font-semibold">Wireless Charging:</span> Compatible with Qi wireless chargers for convenient power-ups without cables.</li>
                <li><span class="font-semibold">Smart App Controls:</span> Use the Nothing X app to customise gestures, adjust EQ, update firmware, and personalise sound profiles.</li>
                <li><span class="font-semibold">Sweat and Splash Resistant:</span> IP54-rated earbuds withstand sweat and light rain, ideal for active lifestyles.</li>
            </ul>
        </div>

        <div class="flex flex-col gap-3">
            <h1 class="font-bold text-2xl">At a glance</h1>
            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3 text-sm">
                <div class="flex justify-between gap-4"><span class="text-gray-500">Noise cancellation</span><span class="font-semibold text-right">Hybrid ANC, up to 45dB</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Audio</span><span class="font-semibold text-right">Hi-Res, LHDC 5.0</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Playback</span><span class="font-semibold text-right">8.5 hrs (40.5 hrs with case)</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Microphones</span><span class="font-semibold text-right">3 per earbud</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Connectivity</span><span class="font-semibold text-right">Multipoint (2 devices)</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Charging</span><span class="font-semibold text-right">Wired + Qi wireless</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Water resistance</span><span class="font-semibold text-right">IP54</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">App</span><span class="font-semibold text-right">Nothing X</span></div>
            </div>
        </div>
    </section>

    {{-- Reviews (sample content: replace with real reviews) --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Customer reviews</h1>
        <h2 class="text-gray-500">4.7 out of 5</h2>

        <div class="grid not-lg:grid-cols-1 lg:grid-cols-3 gap-3">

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
                <p class="text-sm">The transparent design looks great and the noise cancellation works well on the bus.</p>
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
                <p class="text-sm">Battery easily lasts a few days with the case. Calls are clear and pairing is quick.</p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">S</div>
                    <div>
                        <h3 class="font-semibold">Sushmita T.</h3>
                        <span class="text-sm text-(--secondary)">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </span>
                    </div>
                </div>
                <p class="text-sm">Love the EQ controls in the Nothing X app. Switching between phone and laptop is smooth.</p>
            </div>
        </div>
    </section>

    {{-- Related products: edit the $related array at the top --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-5">
        <h1 class="font-bold text-2xl">More from OLIZE STORE</h1>

        <div class="grid not-lg:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($related as $item)
                <div class="shadow-lg p-2 rounded-lg">
                    {{-- Fixed image box: every card image is the same size --}}
                    <div class="h-48 w-full flex items-center justify-center p-3">
                        @if ($item['image'])
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-contain">
                        @else
                            <i class="fa-solid {{ $item['icon'] }} text-5xl text-gray-300"></i>
                        @endif
                    </div>
                    <div class="flex flex-col gap-3">
                        <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Electronics</span>
                        <h2 class="font-bold">{{ $item['name'] }}</h2>
                        <h2 class="text-sm">OLIZE STORE</h2>
                        <h2 class="text-sm">Location: Kathmandu</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">{{ $item['price'] }}</h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $item['rating'] }}</span>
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
                <h1 class="font-bold text-2xl text-white">Sell your products on Reach Network.</h1>
                <h2 class="text-white">Create a seller account and reach customers across Nepal.</h2>
            </div>
            <form action="" class="p-4 items-center flex">
                <button class="border p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

    {{-- Thumbnail click swaps the main image --}}
    <script>
        const mainImage = document.getElementById('mainImage');
        const thumbs = document.querySelectorAll('[data-thumb]');
        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                mainImage.src = thumb.dataset.src;
                thumbs.forEach(function (t) {
                    t.classList.remove('border-(--secondary)');
                    t.classList.add('border-transparent');
                });
                thumb.classList.remove('border-transparent');
                thumb.classList.add('border-(--secondary)');
            });
        });
    </script>

</x-frontend-layout>
