{{-- resources/views/service.blade.php --}}
{{-- Static frontend demo: no controller, no database, no booking logic. --}}

@php
    // ADD YOUR SERVICE IMAGES HERE. First image is shown by default.
    $images = [
        'https://cf.bstatic.com/xdata/images/hotel/max1024x768/671180033.jpg?k=8afcdc084d2fd3fc0fe115f8758ad76c45c2becbbc06ae57bbef3de12c2098c8&o=',
        // asset('images/temple-bell-2.webp'),
        // asset('images/temple-bell-3.webp'),
        // asset('images/temple-bell-4.webp'),
    ];

    // MORE FROM THIS PROVIDER. Set 'image' to a URL, or leave null to show an icon.
    $related = [
        ['name' => 'Super Deluxe Room', 'price' => 'NRP 5,990',  'rating' => '4.5', 'image' => 'https://www.templebellnepal.com/media/rooms/super-deluxe/super-deluxe-mural-01-1440.avif'],
        ['name' => 'Suite Room',         'price' => 'NRP 12,500', 'rating' => '4.8', 'image' => 'https://www.templebellnepal.com/media/rooms/suite/suite-2026-02-1440.avif'],
        ['name' => 'Family Room, Mountain View',       'price' => 'NRP 9,990',  'rating' => '4.7', 'image' => 'https://static.bookstaygo.com/proxy/tapi/lodging/5000000/4570000/4565800/4565706/f9062639.jpg?w=828&webp.quality=75&format=webp&scale=down&mode=crop'],
        ['name' => 'Spa Package',          'price' => 'NRP 3,500',  'rating' => '4.6', 'image' => 'https://www.templebellnepal.com/media/wellness/spa/spa-hotstone-01-960.avif'],
    ];
@endphp

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Services</a> /
            <a href="#" class="hover:text-(--secondary)">Stay</a> /
            <span class="text-(--primary)">Deluxe Double Room</span>
        </p>
    </section>

    {{-- Service main --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Gallery --}}
        <div class="flex flex-col gap-3">
            {{-- Main image box: fixed height, image scales inside it --}}
            <div class="h-80 sm:h-96 w-full rounded-md bg-white flex items-center justify-center shadow-lg p-2">
                <img id="mainImage" src="{{ $images[0] }}" alt="Deluxe Double Room"
                     class="h-full w-full object-cover rounded-md">
            </div>

            {{-- Thumbnails: one box per image in $images --}}
            <div class="grid grid-cols-4 gap-3">
                @foreach ($images as $i => $img)
                    <button type="button"
                            data-thumb
                            data-src="{{ $img }}"
                            class="h-20 w-full rounded-md bg-white overflow-hidden cursor-pointer border-2 {{ $i === 0 ? 'border-(--secondary)' : 'border-transparent' }} hover:border-(--secondary)">
                        <img src="{{ $img }}" alt="Deluxe Double Room view {{ $i + 1 }}"
                             class="h-full w-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Info --}}
        <div class="flex flex-col gap-4">
            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>

            <h1 class="font-bold text-3xl">Deluxe Double Room</h1>

            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                <span>|</span>
                <span>Provided by <a href="#" class="font-semibold text-(--primary) hover:text-(--secondary)">Temple Bell Boutique Hotel &amp; Spa</a></span>
                <span>|</span>
                <span><i class="fa-solid fa-location-dot"></i> Pokhara</span>
            </div>

            <div class="flex items-end gap-2">
                <h2 class="font-bold text-3xl text-(--secondary)">NRP 8,490</h2>
                <span class="text-sm text-gray-500 pb-1">per night</span>
            </div>

            <p>
                A comfortable deluxe double room at Temple Bell Boutique Hotel &amp; Spa in Pokhara,
                with a restful setting, thoughtful amenities and easy access to the best of the city.
            </p>

            <ul class="flex flex-col gap-2 text-sm">
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Double bed</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Free Wi-Fi</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Air conditioning</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Private bathroom</li>
            </ul>

            {{-- Booking box --}}
            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h3 class="font-semibold">Check availability</h3>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="checkin" class="text-sm text-gray-500">Check-in</label>
                        <input id="checkin" type="date" class="border rounded-md px-2 py-1">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="checkout" class="text-sm text-gray-500">Check-out</label>
                        <input id="checkout" type="date" class="border rounded-md px-2 py-1">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="guests" class="text-sm text-gray-500">Guests</label>
                        <input id="guests" type="number" min="1" max="3" value="2" class="border rounded-md px-2 py-1">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="rooms" class="text-sm text-gray-500">Rooms</label>
                        <input id="rooms" type="number" min="1" value="1" class="border rounded-md px-2 py-1">
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button"
                            class="flex-1 min-w-40 border rounded-md px-4 py-2 font-semibold text-white bg-(--secondary) hover:bg-black">
                        Book now
                    </button>
                    <button type="button"
                            class="flex-1 min-w-40 border rounded-md px-4 py-2 font-semibold text-(--primary) hover:text-white hover:bg-black">
                        Contact provider
                    </button>
                    <button type="button" aria-label="Add to wishlist"
                            class="w-11 border rounded-md text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <span class="text-sm text-green-700 font-semibold">Rooms available</span>
            </div>

            {{-- Provider card --}}
            <div class="shadow-lg rounded-md p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold shrink-0">TB</div>
                    <div>
                        <h3 class="font-semibold">Temple Bell Boutique Hotel &amp; Spa</h3>
                        <h4 class="text-sm text-gray-500">Pokhara</h4>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{route('serviceprofile')}}" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">View profile</a>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>
            </div>
        </div>
    </section>

    {{-- About and details --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 flex flex-col gap-3">
            <h1 class="font-bold text-2xl">About this stay</h1>
            <p>
                The Deluxe Double Room at Temple Bell Boutique Hotel &amp; Spa is made for couples and
                solo travellers who want a calm, comfortable base in Pokhara. Relax after a day of
                exploring the lakeside, mountains and local cafes.
            </p>
            <p>
                The hotel also offers spa services, so you can unwind during your stay.
            </p>

            <h2 class="font-bold text-lg mt-2">Amenities</h2>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <span><i class="fa-solid fa-wifi text-(--secondary)"></i> Free Wi-Fi</span>
                <span><i class="fa-solid fa-snowflake text-(--secondary)"></i> Air conditioning</span>
                <span><i class="fa-solid fa-bath text-(--secondary)"></i> Private bathroom</span>
                <span><i class="fa-solid fa-spa text-(--secondary)"></i> Spa</span>
                <span><i class="fa-solid fa-tv text-(--secondary)"></i> Flat-screen TV</span>
                <span><i class="fa-solid fa-utensils text-(--secondary)"></i> Restaurant</span>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <h1 class="font-bold text-2xl">Stay details</h1>
            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3 text-sm">
                <div class="flex justify-between gap-4"><span class="text-gray-500">Room type</span><span class="font-semibold text-right">Deluxe Double Room</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Bed</span><span class="font-semibold text-right">1 double bed</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Max guests</span><span class="font-semibold text-right">2</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Check-in</span><span class="font-semibold text-right">From 2:00 PM</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Check-out</span><span class="font-semibold text-right">Until 11:00 AM</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Location</span><span class="font-semibold text-right">Pokhara</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Cancellation</span><span class="font-semibold text-right">Ask provider</span></div>
            </div>
        </div>
    </section>

    {{-- Reviews (sample content: replace with real reviews) --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Guest reviews</h1>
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
                <p class="text-sm">Clean, quiet room and very friendly staff. Perfect for a relaxing weekend.</p>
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
                <p class="text-sm">Comfortable bed and good value for the price. Easy to reach the lakeside.</p>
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
                <p class="text-sm">The spa was a great bonus. Would stay again on our next trip to Pokhara.</p>
            </div>
        </div>
    </section>

    {{-- Related services: edit the $related array at the top --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-5">
        <h1 class="font-bold text-2xl">More from Temple Bell Boutique Hotel &amp; Spa</h1>

        <div class="grid not-lg:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($related as $item)
                <div class="shadow-lg p-2 rounded-lg hover:scale-102 transition-transform duration-300">
                    {{-- Fixed image box: every card image is the same size --}}
                    <div class="h-48 w-full flex items-center justify-center p-3">
                        @if ($item['image'])
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover rounded-md">
                        @else
                            <i class="fa-solid {{ $item['icon'] }} text-5xl text-gray-300"></i>
                        @endif
                    </div>
                    <div class="flex flex-col gap-3">
                        <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Stay</span>
                        <h2 class="font-bold">{{ $item['name'] }}</h2>
                        <h2 class="text-sm">Location: Pokhara</h2>
                        <h2 class="text-sm">Temple Bell Boutique Hotel &amp; Spa</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">{{ $item['price'] }}</h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> {{ $item['rating'] }}</span>
                        </div>
                        <a href="{{ route('service') }}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Provider call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">List your services on Reach Network.</h1>
                <h2 class="text-white">Create a provider account and reach travellers and customers across Nepal.</h2>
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
