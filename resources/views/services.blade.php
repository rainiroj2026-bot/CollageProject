{{-- resources/views/services.blade.php --}}
{{-- Static frontend demo: no controller, no database, no working filters. --}}

@php
    // ADD OR EDIT SERVICES HERE. Set 'image' to a URL or asset('images/...'); null shows the icon.
    // Optional keys: 'old_price' (struck-through price), 'badge' + 'badge_style' ('secondary' or 'primary').
    $services = [
        [
            'category' => 'Stay',
            'name'     => 'Temple Bell Boutique Hotel & Spa',
            'location' => 'Pokhara',
            'price'    => 'NRP 8,490',
            'unit'     => 'night',
            'old_price'=> 'NRP 10,613',
            'rating'   => '4.8',
            'badge'    => '20% off',
            'badge_style' => 'secondary',
            'image'    => 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/671180033.jpg?k=8afcdc084d2fd3fc0fe115f8758ad76c45c2becbbc06ae57bbef3de12c2098c8&o=',
            'icon'     => 'fa-hotel',
        ],
        [
            'category' => 'Vehicle Rental',
            'name'     => 'Royal Enfield Himalayan 411',
            'location' => 'Kathmandu',
            'price'    => 'NRP 2,100',
            'unit'     => 'day',
            'rating'   => '4.6',
            'image'    => 'https://th.bing.com/th/id/OIP.Fzpe2EPimQiQmwpu2MhUIAHaE8?w=275&h=183&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', // asset('images/himalayan.webp')
        ],
        [
            'category' => 'Attractions',
            'name'     => 'Sarangkot Sunrise Tour',
            'location' => 'Pokhara',
            'price'    => 'NRP 1,800',
            'unit'     => 'person',
            'rating'   => '4.9',
            'image'    => 'https://th.bing.com/th/id/OIP.ttFTzSVNverrcIl465EXSAHaFj?w=230&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', // asset('images/sarangkot.webp')
        ],
        [
            'category' => 'Packages',
            'name'     => 'Chitwan Jungle Safari Package',
            'location' => 'Chitwan',
            'price'    => 'NRP 9,500',
            'unit'     => 'person',
            'rating'   => '4.7',
            'badge'    => '3 days',
            'badge_style' => 'primary',
            'image'    => 'https://th.bing.com/th/id/OIP.xliz3kz3sJ0zmqz81TpxRAHaE8?w=260&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', // asset('images/chitwan.webp')
        ],
    ];
@endphp

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> / Services
        </p>
        <h1 class="font-bold text-2xl">Services</h1>
        <h2 class="text-gray-500">Find stays, rentals, attractions and packages from trusted providers.</h2>
    </section>

    {{-- Service type tabs --}}
    <section class="w-full px-4 pt-4 sm:px-12">
        <div class="flex gap-2 overflow-x-auto pb-2">
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold bg-(--primary) text-white border-(--primary)">All</a>
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold text-(--primary) hover:bg-black hover:text-white">Stay</a>
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold text-(--primary) hover:bg-black hover:text-white">Vehicle Rental</a>
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold text-(--primary) hover:bg-black hover:text-white">Offers</a>
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold text-(--primary) hover:bg-black hover:text-white">Attractions</a>
            <a href="#" class="shrink-0 border rounded-xl px-3 py-1 text-sm font-semibold text-(--primary) hover:bg-black hover:text-white">Packages</a>
        </div>
    </section>

    {{-- Filters + services --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Filters --}}
        <aside class="col-span-1">
            <details open class="shadow-lg rounded-md p-4 lg:[&>summary]:hidden">
                <summary class="font-bold text-lg cursor-pointer">Filters</summary>

                <form class="flex flex-col gap-5 pt-3">

                    <div>
                        <h3 class="font-semibold mb-2">Location</h3>
                        <select class="w-full border rounded-md px-2 py-1 text-sm bg-white">
                            <option>All Nepal</option>
                            <option>Kathmandu</option>
                            <option>Pokhara</option>
                            <option>Chitwan</option>
                            <option>Dharan</option>
                        </select>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Budget (NRP)</h3>
                        <div class="flex items-center gap-2">
                            <input type="number" placeholder="Min" class="w-full border rounded-md px-2 py-1 text-sm">
                            <span class="text-gray-500">-</span>
                            <input type="number" placeholder="Max" class="w-full border rounded-md px-2 py-1 text-sm">
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Provider</h3>
                        <div class="flex flex-col gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="checkbox" class="accent-(--secondary)"> Verified only</label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="accent-(--secondary)"> Has current offers</label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="accent-(--secondary)"> Free cancellation</label>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Rating</h3>
                        <div class="flex flex-col gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="radio" name="rating" class="accent-(--secondary)"> 4 stars &amp; up</label>
                            <label class="flex items-center gap-2"><input type="radio" name="rating" class="accent-(--secondary)"> 3 stars &amp; up</label>
                            <label class="flex items-center gap-2"><input type="radio" name="rating" checked class="accent-(--secondary)"> Any</label>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="button" class="flex-1 border rounded-md px-3 py-1 font-semibold text-white bg-(--secondary) hover:bg-black">Apply</button>
                        <button type="reset" class="flex-1 border rounded-md px-3 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">Clear</button>
                    </div>
                </form>
            </details>
        </aside>

        {{-- Service cards --}}
        <div class="lg:col-span-3 flex flex-col gap-5">

            <div class="flex flex-wrap justify-between items-center gap-3">
                <p class="text-sm text-gray-500"><span class="font-bold text-(--primary)">6</span> services</p>

                <div class="flex items-center gap-2 text-sm">
                    <label for="sort" class="text-gray-500">Sort by</label>
                    <select id="sort" class="border rounded-md px-2 py-1 bg-white">
                        <option>Featured</option>
                        <option>Top rated</option>
                        <option>Price: low to high</option>
                        <option>Price: high to low</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($services as $service)
                    <div class="group flex flex-col w-full rounded-lg shadow-lg bg-white overflow-hidden hover:scale-102 hover:shadow-xl transition duration-300">

                        {{-- Image box: fixed size, image always fills it --}}
                        <div class="relative h-52 w-full overflow-hidden bg-gray-200 flex items-center justify-center">
                            @if (!empty($service['image']))
                                <img src="{{ $service['image'] }}"
                                    alt="{{ $service['name'] }}"
                                    class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <i class="fa-solid {{ $service['icon'] }} text-5xl text-gray-400"></i>
                            @endif

                            {{-- Badge (offer, duration, etc.) --}}
                            @if (!empty($service['badge']))
                                <span class="absolute top-3 left-3 {{ ($service['badge_style'] ?? 'secondary') === 'primary' ? 'bg-(--primary)' : 'bg-(--secondary)' }} text-white text-xs font-semibold px-2 py-1 rounded-xl shadow">
                                    {{ $service['badge'] }}
                                </span>
                            @endif

                            {{-- Wishlist --}}
                            <button type="button" aria-label="Add to wishlist"
                                    class="absolute top-3 right-3 h-8 w-8 rounded-full bg-white/90 text-(--primary) hover:text-(--secondary) flex items-center justify-center shadow">
                                <i class="fa-regular fa-heart"></i>
                            </button>

                            {{-- Rating chip --}}
                            <span class="absolute bottom-3 left-3 bg-white/90 text-sm font-semibold px-2 py-0.5 rounded-xl shadow">
                                <i class="fa-solid fa-star text-(--secondary)"></i> {{ $service['rating'] }}
                            </span>
                        </div>

                        {{-- Details --}}
                        <div class="flex flex-col gap-2 p-4">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">{{ $service['category'] }}</span>

                            <h2 class="font-bold leading-snug line-clamp-2 min-h-[2.75rem]">{{ $service['name'] }}</h2>

                            <h2 class="text-sm text-gray-500">
                                <i class="fa-solid fa-location-dot text-(--secondary)"></i> {{ $service['location'] }}
                            </h2>

                            <div class="flex flex-col leading-tight mt-1 min-h-[2.75rem] justify-end">
                                @if (!empty($service['old_price']))
                                    <span class="text-xs text-gray-400 line-through">{{ $service['old_price'] }}</span>
                                @endif
                                <h2 class="font-bold text-lg">{{ $service['price'] }} <span class="text-sm font-normal text-gray-500">/ {{ $service['unit'] }}</span></h2>
                            </div>

                            <a href="{{ route('service') }}"
                            class="text-center border rounded-md px-2 py-1.5 font-semibold text-(--primary) hover:text-white hover:bg-black">
                                View details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination (static) --}}
            <div class="flex justify-center gap-2 text-sm font-semibold pt-4">
                <a href="#" class="border rounded-md px-3 py-1 text-gray-400">Prev</a>
                <a href="#" class="border rounded-md px-3 py-1 bg-(--primary) text-white border-(--primary)">1</a>
                <a href="#" class="border rounded-md px-3 py-1 text-(--primary) hover:text-white hover:bg-black">2</a>
                <a href="#" class="border rounded-md px-3 py-1 text-(--primary) hover:text-white hover:bg-black">3</a>
                <a href="#" class="border rounded-md px-3 py-1 text-(--primary) hover:text-white hover:bg-black">Next</a>
            </div>
        </div>
    </section>

    {{-- Provider call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full height-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">
                    Offer a service on Reach Network.
                </h1>
                <h2 class="text-white">
                    Join as a service provider and reach travellers and customers.
                </h2>
            </div>
            <form action="" class="p-4 right-8 items-center flex">
                <button class="border-1 p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
