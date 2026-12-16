{{-- resources/views/service.blade.php --}}
{{-- Static frontend demo: no controller, no database, no booking logic. --}}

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
            <div class="h-80 sm:h-96 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400 shadow-lg">
                <i class="fa-solid fa-bed text-7xl"></i>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 border-2 border-(--secondary)">
                    <i class="fa-solid fa-bed text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-couch text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-bath text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-image text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="flex flex-col gap-4">
            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>

            <h1 class="font-bold text-3xl">Deluxe Double Room</h1>

            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.8 (124 reviews)</span>
                <span>|</span>
                <span>By <a href="#" class="font-semibold text-(--primary) hover:text-(--secondary)">Temple Bell Boutique Hotel &amp; Spa</a></span>
                <span>|</span>
                <span><i class="fa-solid fa-location-dot"></i> Pokhara</span>
            </div>

            <h2 class="font-bold text-3xl text-(--secondary)">
                NRP 8,490 <span class="text-base font-normal text-gray-500">/ night</span>
            </h2>

            <p>
                Deluxe Double Room is designed to provide a relaxing &amp; comfortable stay, featuring twin beds
                with soft linens &amp; pillows for a restful sleep. A cosy living area with warm lighting offers
                the perfect spot to unwind.
            </p>

            <ul class="grid grid-cols-2 gap-2 text-sm">
                <li><i class="fa-solid fa-bed text-(--secondary)"></i> Twin beds</li>
                <li><i class="fa-solid fa-user-group text-(--secondary)"></i> Up to 2 guests</li>
                <li><i class="fa-solid fa-wifi text-(--secondary)"></i> Free Wi-Fi</li>
                <li><i class="fa-solid fa-couch text-(--secondary)"></i> Living area</li>
            </ul>

            {{-- Booking box --}}
            <form class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h3 class="font-bold text-lg">Check availability</h3>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="checkin" class="text-sm font-semibold">Check-in</label>
                        <input id="checkin" type="date" class="border rounded-md px-2 py-1 text-sm">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="checkout" class="text-sm font-semibold">Check-out</label>
                        <input id="checkout" type="date" class="border rounded-md px-2 py-1 text-sm">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="guests" class="text-sm font-semibold">Guests</label>
                    <select id="guests" class="border rounded-md px-2 py-1 text-sm bg-white">
                        <option>1 guest</option>
                        <option selected>2 guests</option>
                    </select>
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
                    <button type="button" aria-label="Save to wishlist"
                            class="w-11 border rounded-md text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
            </form>

            {{-- Provider card --}}
            <div class="shadow-lg rounded-md p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TB</div>
                    <div>
                        <h3 class="font-semibold">Temple Bell Boutique Hotel &amp; Spa</h3>
                        <h4 class="text-sm text-gray-500">Service Provider</h4>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="#" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">View profile</a>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>
            </div>
        </div>
    </section>

    {{-- About and room details --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 flex flex-col gap-3">
            <h1 class="font-bold text-2xl">About this room</h1>
            <p>
                Deluxe Double Room is designed to provide a relaxing &amp; comfortable stay, featuring twin beds
                with soft linens &amp; pillows for a restful sleep.
            </p>
            <p>
                A cosy living area with warm lighting offers the perfect spot to unwind after a day out in Pokhara.
            </p>

            <h2 class="font-bold text-xl pt-3">Amenities</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                <span><i class="fa-solid fa-wifi text-(--secondary)"></i> Free Wi-Fi</span>
                <span><i class="fa-solid fa-snowflake text-(--secondary)"></i> Air conditioning</span>
                <span><i class="fa-solid fa-shower text-(--secondary)"></i> Hot water</span>
                <span><i class="fa-solid fa-mug-hot text-(--secondary)"></i> Tea and coffee</span>
                <span><i class="fa-solid fa-tv text-(--secondary)"></i> Flat-screen TV</span>
                <span><i class="fa-solid fa-spa text-(--secondary)"></i> Spa access</span>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <h1 class="font-bold text-2xl">Room details</h1>
            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Bed type</span><span class="font-semibold">Twin beds</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Guests</span><span class="font-semibold">Up to 2</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Check-in</span><span class="font-semibold">From 2:00 PM</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Check-out</span><span class="font-semibold">Until 11:00 AM</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Cancellation</span><span class="font-semibold">Free up to 48 hrs</span></div>
            </div>
        </div>
    </section>

    {{-- Reviews --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Guest reviews</h1>
        <h2 class="text-gray-500">4.8 out of 5 from 124 reviews</h2>

        <div class="grid not-lg:grid-cols-1 lg:grid-cols-3 gap-3">

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">M</div>
                    <div>
                        <h3 class="font-semibold">Maya P.</h3>
                        <span class="text-sm text-(--secondary)">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </span>
                    </div>
                </div>
                <p class="text-sm">Beds were very comfortable and the room was quiet. The warm lighting made it feel homely.</p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">D</div>
                    <div>
                        <h3 class="font-semibold">Dipesh R.</h3>
                        <span class="text-sm text-(--secondary)">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                        </span>
                    </div>
                </div>
                <p class="text-sm">Staff were friendly and check-in was quick. Great spot to relax after a long day.</p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">K</div>
                    <div>
                        <h3 class="font-semibold">Kritika B.</h3>
                        <span class="text-sm text-(--secondary)">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </span>
                    </div>
                </div>
                <p class="text-sm">Clean, cosy and well located. The spa was a nice bonus during our stay.</p>
            </div>
        </div>
    </section>

    {{-- More from this provider --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-5">
        <h1 class="font-bold text-2xl">More from Temple Bell Boutique Hotel &amp; Spa</h1>

        <div class="grid not-lg:grid-cols-2 lg:grid-cols-4 gap-3">

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-bed text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>
                    <h2 class="font-bold">Standard Single Room</h2>
                    <h2 class="text-sm">Location: Pokhara</h2>
                    <h2 class="font-bold">NRP 5,490</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-people-roof text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>
                    <h2 class="font-bold">Family Suite</h2>
                    <h2 class="text-sm">Location: Pokhara</h2>
                    <h2 class="font-bold">NRP 12,900</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-spa text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Packages</span>
                    <h2 class="font-bold">Couple Spa Package</h2>
                    <h2 class="text-sm">Location: Pokhara</h2>
                    <h2 class="font-bold">NRP 9,500</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-tag text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Offers</span>
                    <h2 class="font-bold">Weekend Stay Offer</h2>
                    <h2 class="text-sm">Location: Pokhara</h2>
                    <h2 class="font-bold">NRP 7,200</h2>
                </div>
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
