{{-- resources/views/provider.blade.php --}}
{{-- Static frontend demo: no controller, no database, no follow/contact logic. --}}

@php
    // PROVIDER DETAILS. Set 'cover' and 'logo' to a URL or asset('images/...'); null shows a placeholder.
    $provider = [
        'name'      => 'Temple Bell Boutique Hotel & Spa',
        'initials'  => 'TB',
        'type'      => 'Stay, Packages',
        'location'  => 'Pokhara',
        'rating'    => '4.8',
        'reviews'   => '124',
        'cover'     => 'https://www.templebellnepal.com/media/dining/yak-and-yeti/yak-yeti-2026-03-960.avif', // asset('images/temple-bell-cover.webp')
        'logo'      => null, // asset('images/temple-bell-logo.webp')
        'followers' => '2.4k',
        'posts'     => '48',
    ];

    // SERVICES. Set 'image' to a URL or asset('images/...'); null shows the icon.
    $services = [
        [
            'name' => 'Deluxe Double Room', 'category' => 'Stay', 'price' => 'NRP 8,490', 'unit' => '/ night', 'rating' => '4.7',
            'image' => 'https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-2048.avif',
        ],
        [
            'name' => 'Super Deluxe Room', 'category' => 'Stay', 'price' => 'NRP 12,990', 'unit' => '/ night', 'rating' => '4.8',
            'image' => 'https://www.templebellnepal.com/media/rooms/super-deluxe/super-deluxe-mural-01-1440.avif',
        ],
        [
            'name' => 'Suite Room', 'category' => 'Packages', 'price' => 'NRP 9,500', 'unit' => '/ couple', 'rating' => '4.9',
            'image' => 'https://www.templebellnepal.com/media/rooms/suite/suite-2026-02-1440.avif',
        ],
        [
            'name' => 'Spa Package', 'category' => 'Offers', 'price' => 'NRP 3,500', 'unit' => '/ night', 'rating' => '4.6',
            'image' => 'https://www.templebellnepal.com/media/wellness/spa/spa-hotstone-01-960.avif',
        ],
    ];

    // POSTS. Set 'image' to a URL or asset('images/...'); null shows the icon.
    $posts = [
        [
            'time' => '2 hours ago',
            'text' => 'Deluxe Double Room is designed to provide a relaxing & comfortable stay, featuring twin beds with soft linens & pillows for a restful sleep.',
            'image' => 'https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-2048.avif',
        ],
        [
            'time' => '3 days ago',
            'text' => 'Our weekend stay offer is live. Book two nights and enjoy a relaxing spa session.',
            'image' => 'https://www.templebellnepal.com/media/wellness/spa/spa-hotstone-01-960.avif',
        ],
    ];

    // REVIEWS (sample content: replace with real reviews). 'stars' is the number of filled stars out of 5.
    $reviews = [
        ['name' => 'Maya P.',   'letter' => 'M', 'color' => 'bg-(--secondary)', 'stars' => 5, 'text' => 'Beds were very comfortable and the room was quiet. The warm lighting made it feel homely.'],
        ['name' => 'Dipesh R.', 'letter' => 'D', 'color' => 'bg-(--primary)',   'stars' => 4, 'text' => 'Staff were friendly and check-in was quick. Great spot to relax after a long day.'],
    ];
@endphp

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Services</a> /
            <span class="text-(--primary)">{{ $provider['name'] }}</span>
        </p>
    </section>

    {{-- Profile header --}}
    <section class="w-full p-4 sm:px-12 sm:py-6">
        <div class="shadow-lg rounded-md overflow-hidden">

            {{-- Cover: fixed height, image fills it --}}
            <div class="h-40 sm:h-56 w-full bg-gray-200 flex items-center justify-center text-gray-400 overflow-hidden">
                @if ($provider['cover'])
                    <img src="{{ $provider['cover'] }}" alt="" class="h-full w-full object-cover">
                @else
                    <i class="fa-solid fa-image text-5xl"></i>
                @endif
            </div>

            <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-end gap-4">

                {{-- Avatar: fixed size, logo fills the circle --}}
                <div class="-mt-16 sm:-mt-20 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-(--primary) text-white border-4 border-white flex items-center justify-center text-3xl font-bold shrink-0 overflow-hidden">
                    @if ($provider['logo'])
                        <img src="{{ $provider['logo'] }}" alt="{{ $provider['name'] }} logo" class="h-full w-full object-cover">
                    @else
                        {{ $provider['initials'] }}
                    @endif
                </div>

                {{-- Name and details --}}
                <div class="flex flex-col gap-2 flex-1">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Service Provider</span>
                    <h1 class="font-bold text-2xl sm:text-3xl">{{ $provider['name'] }}</h1>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                        <span><i class="fa-solid fa-location-dot"></i> {{ $provider['location'] }}</span>
                        <span>|</span>
                        <span><i class="fa-solid fa-star text-(--secondary)"></i> {{ $provider['rating'] }} ({{ $provider['reviews'] }} reviews)</span>
                        <span>|</span>
                        <span>{{ $provider['type'] }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <button type="button" class="border rounded-md px-4 py-2 font-semibold text-white bg-(--secondary) hover:bg-black">Follow</button>
                    <button type="button" class="border rounded-md px-4 py-2 font-semibold text-(--primary) hover:text-white hover:bg-black">Contact</button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 border-t text-center">
                <div class="p-4">
                    <h2 class="font-bold text-xl">{{ $provider['followers'] }}</h2>
                    <h3 class="text-sm text-gray-500">Followers</h3>
                </div>
                <div class="p-4 border-x">
                    <h2 class="font-bold text-xl">{{ $provider['posts'] }}</h2>
                    <h3 class="text-sm text-gray-500">Posts</h3>
                </div>
                <div class="p-4">
                    <h2 class="font-bold text-xl">{{ count($services) }}</h2>
                    <h3 class="text-sm text-gray-500">Services</h3>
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
                    {{ $provider['name'] }} offers relaxing and comfortable stays in {{ $provider['location'] }}, with
                    cosy rooms, warm lighting and a spa to help you unwind.
                </p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h2 class="font-bold text-xl">Contact</h2>
                <div class="flex flex-col gap-3 text-sm">
                    <span><i class="fa-solid fa-location-dot w-5 text-(--secondary)"></i> Lakeside, Pokhara</span>
                    <span><i class="fa-solid fa-phone w-5 text-(--secondary)"></i> +977 98XXXXXXXX</span>
                    <span><i class="fa-solid fa-envelope w-5 text-(--secondary)"></i> hello@templebell.example</span>
                    <span><i class="fa-solid fa-clock w-5 text-(--secondary)"></i> Open 24 hours</span>
                </div>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp" class="w-9 h-9 rounded-full border flex items-center justify-center text-(--primary) hover:bg-(--secondary) hover:text-white"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </aside>

        {{-- Right: services, posts, reviews --}}
        <div class="lg:col-span-2 flex flex-col gap-8">

            {{-- Services --}}
            <div class="flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <h1 class="font-bold text-2xl">Services</h1>
                    <a href="#" class="font-semibold text-(--secondary) hover:text-black">View all</a>
                </div>

                <div class="grid grid-cols-2 xl:grid-cols-3 gap-3">
                    @foreach ($services as $service)
                        <div class="shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">

                            {{-- Fixed image box: every service image is the same size --}}
                            <div class="relative h-48 w-full flex items-center justify-center p-3">
                                @if ($service['image'])
                                    <img src="{{ $service['image'] }}" alt="{{ $service['name'] }}" class="h-full w-full object-cover rounded-md">
                                @else
                                    <i class="fa-solid {{ $service['icon'] }} text-5xl text-gray-300"></i>
                                @endif
                                <button type="button" aria-label="Add to wishlist"
                                        class="absolute top-1 right-1 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                                    <i class="fa-regular fa-heart"></i>
                                </button>
                            </div>

                            <div class="flex flex-col gap-3">
                                <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">{{ $service['category'] }}</span>
                                <h2 class="font-bold">{{ $service['name'] }}</h2>
                                <h2 class="text-sm">Location: {{ $provider['location'] }}</h2>
                                <div class="flex justify-between items-center">
                                    <h2 class="font-bold">{{ $service['price'] }} <span class="text-sm font-normal text-gray-500">{{ $service['unit'] }}</span></h2>
                                    <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $service['rating'] }}</span>
                                </div>
                                <a href="{{ route('service') }}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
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
                            <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold overflow-hidden shrink-0">
                                @if ($provider['logo'])
                                    <img src="{{ $provider['logo'] }}" alt="" class="h-full w-full object-cover">
                                @else
                                    {{ $provider['initials'] }}
                                @endif
                            </div>
                            <div>
                                <h2 class="font-semibold">{{ $provider['name'] }}</h2>
                                <h2 class="text-sm text-gray-500">{{ $post['time'] }}</h2>
                            </div>
                        </div>
                        <div class="p-3 flex flex-col gap-3">
                            <h3>{{ $post['text'] }}</h3>

                            {{-- Fixed post image box --}}
                            <div class="h-64 w-full rounded-md bg-gray-100 flex items-center justify-center text-gray-300 overflow-hidden">
                                @if ($post['image'])
                                    <img src="{{ $post['image'] }}" alt="" class="h-full w-full object-cover">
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
                <h1 class="font-bold text-2xl">Guest reviews</h1>
                <h2 class="text-gray-500 -mt-3">{{ $provider['rating'] }} out of 5 from {{ $provider['reviews'] }} reviews</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($reviews as $review)
                        <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                            <div class="flex items-center gap-2">
                                <div class="h-10 w-10 rounded-full {{ $review['color'] }} text-white flex items-center justify-center font-bold">{{ $review['letter'] }}</div>
                                <div>
                                    <h3 class="font-semibold">{{ $review['name'] }}</h3>
                                    <span class="text-sm text-(--secondary)">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $review['stars'] ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                        @endfor
                                    </span>
                                </div>
                            </div>
                            <p class="text-sm">{{ $review['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Provider call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">Offer a service on Reach Network.</h1>
                <h2 class="text-white">Join as a service provider and reach travellers and customers.</h2>
            </div>
            <form action="" class="p-4 items-center flex">
                <button class="border p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
