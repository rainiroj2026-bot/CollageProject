{{-- resources/views/services.blade.php --}}
{{-- Static frontend demo: no controller, no database, no filters. --}}

@php
    // CATEGORIES. Each card shows up to 4 sub-categories as small tiles.
    // 'link' must match the section id below: the slug of the category name.
    // Set a sub-category 'image' to a URL or asset('images/...'); null shows the icon.
    $categories = [
        [
            'name' => 'Travel & Stay', 'link' => '#stay',
            'items' => [
                ['label' => 'Hotels',    'icon' => 'fa-hotel',          'image' => null],
                ['label' => 'Homestays', 'icon' => 'fa-house',          'image' => null],
                ['label' => 'Resorts',   'icon' => 'fa-umbrella-beach', 'image' => null],
                ['label' => 'Hostels',   'icon' => 'fa-bed',            'image' => null],
            ],
        ],
        [
            'name' => 'Vehicle Rental', 'link' => '#vehicle-rental',
            'items' => [
                ['label' => 'Bikes',    'icon' => 'fa-motorcycle',   'image' => null],
                ['label' => 'Four wheeler',     'icon' => 'fa-car',          'image' => null],
                ['label' => 'Scooty',    'icon' => 'fa-motorcycle', 'image' => null],
                ['label' => 'Bicycles', 'icon' => 'fa-bicycle',      'image' => null],
            ],
        ],
        [
            'name' => 'Attractions & Adventures', 'link' => '#attractions',
            'items' => [
                ['label' => 'Treks',       'icon' => 'fa-person-hiking', 'image' => null],
                ['label' => 'Bunjee jumping', 'icon' => 'fa-person-falling',        'image' => null],
                ['label' => 'Boating',     'icon' => 'fa-sailboat',      'image' => null],
                ['label' => 'Parachuting',   'icon' => 'fa-person-paragliding',      'image' => null],
            ],
        ],
        [
            'name' => 'Packages', 'link' => '#packages',
            'items' => [
                ['label' => 'Trial trek', 'icon' => 'fa-mountain',         'image' => null],
                ['label' => 'Honeymoon',      'icon' => 'fa-heart',       'image' => null],
                ['label' => 'Family',         'icon' => 'fa-people-roof', 'image' => null],
                ['label' => 'Group tours',    'icon' => 'fa-users',       'image' => null],
            ],
        ],
        [
            'name' => 'Delivery & Parcel', 'link' => '#delivery-parcel',
            'items' => [
                ['label' => 'Same-day delivery', 'icon' => 'fa-truck-fast',    'image' => null],
                ['label' => 'Parcel pickup',     'icon' => 'fa-box',           'image' => null],
                ['label' => 'Courier',           'icon' => 'fa-motorcycle',    'image' => null],
                ['label' => 'Cargo & freight',   'icon' => 'fa-boxes-stacked', 'image' => null],
            ],
        ],
    ];

    // SERVICES. 'category' must match a category name above.
    // Set 'image' to a URL or asset('images/...'); null shows the icon.
    $services = [
        [
            'category' => 'Stay', 'name' => 'Deluxe Double Room', 'provider' => 'Temple Bell Boutique Hotel & Spa',
            'location' => 'Pokhara', 'price' => 'NRP 8,490', 'unit' => '/ night', 'rating' => '4.7',
            'image' => 'https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-2048.avif',
        ],
        [
            'category' => 'Rental', 'name' => 'Royal Enfield Himalayan 411', 'provider' => 'Royal Enfield Himalayan 411',
            'location' => 'Pokhara', 'price' => 'NRP 2,000', 'unit' => '/ day', 'rating' => '4.7',
            'image' => 'https://th.bing.com/th/id/OIP.Fzpe2EPimQiQmwpu2MhUIAHaE8?w=275&h=183&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3',
        ],
        [
            'category' => 'Vehicle Rental', 'name' => 'Pokhara City Sightseeing', 'provider' => 'Tour guide',
            'location' => 'Pokhara', 'price' => 'NRP 3,100', 'unit' => null, 'rating' => '4.6',
            'image' => 'https://q-xx.bstatic.com/xdata/images/xphoto/max1200/762356447.webp?k=40f6628347864987ca5f7525f6165c798ded368f678c10e3153323de77e284ee&o=',
        ],
        
    ];

    // Group services by category so each category gets its own section (and a working anchor link).
    $servicesByCategory = collect($services)->groupBy('category');
@endphp

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-(--secondary)">Home</a> / Services
        </p>
        <h1 class="font-bold text-2xl">Services</h1>
        <h2 class="text-gray-500">Book stays, rentals, attractions and more from local providers on Reach Network.</h2>
    </section>

    {{-- Browse by category --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Browse by category</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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

                    <a href="{{ $category['link'] }}" class="mt-auto font-semibold text-(--secondary) hover:text-black">Browse {{ strtolower($category['name']) }}</a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Services --}}
    <section class="w-full p-4 sm:px-12 sm:py-6 flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h1 class="font-bold text-2xl">Featured services</h1>
            <a href="#" class="font-semibold text-(--secondary) hover:text-black">View all</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($services as $service)
                <div id="{{ \Illuminate\Support\Str::slug($service['category']) }}" class="shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">

                    {{-- Fixed image box: every service image is the same size --}}
                    <div class="relative h-48 w-full flex items-center justify-center p-3">
                        @if ($service['image'])
                            <img src="{{ $service['image'] }}" alt="{{ $service['name'] }}" class="h-full w-full object-contain">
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
                        <h2 class="text-sm">{{ $service['provider'] }}, {{ $service['location'] }}</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">{{ $service['price'] }} <span class="text-sm font-normal text-gray-500">{{ $service['unit'] }}</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $service['rating'] }}</span>
                        </div>
                        <a href="{{ route('service') }}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>
            @endforeach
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
