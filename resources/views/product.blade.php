{{-- resources/views/product.blade.php --}}
{{-- Static frontend demo: no controller, no database, no cart logic. --}}

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Market place</a> /
            <a href="#" class="hover:text-(--secondary)">Electronics</a> /
            <span class="text-(--primary)">Wireless Earbuds Pro</span>
        </p>
    </section>

    {{-- Product main --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Gallery --}}
        <div class="flex flex-col gap-3">
            <div class="h-80 sm:h-96 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400 shadow-lg">
                <i class="fa-solid fa-headphones text-7xl"></i>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 border-2 border-(--secondary)">
                    <i class="fa-solid fa-headphones text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-battery-full text-xl"></i>
                </div>
                <div class="h-20 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 hover:border-2 hover:border-(--secondary) cursor-pointer">
                    <i class="fa-solid fa-image text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="flex flex-col gap-4">
            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>

            <h1 class="font-bold text-3xl">Wireless Earbuds Pro</h1>

            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.5 (86 reviews)</span>
                <span>|</span>
                <span>Sold by <a href="#" class="font-semibold text-(--primary) hover:text-(--secondary)">Tech Hub Nepal</a></span>
                <span>|</span>
                <span><i class="fa-solid fa-location-dot"></i> Biratnagar</span>
            </div>

            <h2 class="font-bold text-3xl text-(--secondary)">NRP 4,990</h2>

            <p>
                Comfortable true wireless earbuds with active noise cancellation, clear calls and a
                charging case that keeps the music going all day.
            </p>

            <ul class="flex flex-col gap-2 text-sm">
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Active noise cancellation</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Up to 6 hours playback, 24 hours with the case</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Bluetooth 5.3 with fast pairing</li>
                <li><i class="fa-solid fa-check text-(--secondary)"></i> Splash and sweat resistant</li>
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
                    <div class="h-12 w-12 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TH</div>
                    <div>
                        <h3 class="font-semibold">Tech Hub Nepal</h3>
                        <h4 class="text-sm text-gray-500">Marketplace seller</h4>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="#" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">View profile</a>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Description and specs --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 flex flex-col gap-3">
            <h1 class="font-bold text-2xl">About this product</h1>
            <p>
                Wireless Earbuds Pro are made for daily use, from the morning commute to workouts and
                long calls. The soft ear tips keep them comfortable and the noise cancellation blocks out
                traffic and crowds so you can focus on what you are listening to.
            </p>
            <p>
                The compact charging case fits in a pocket, and the earbuds pair automatically with your
                phone as soon as you open it.
            </p>
        </div>

        <div class="flex flex-col gap-3">
            <h1 class="font-bold text-2xl">Specifications</h1>
            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Connectivity</span><span class="font-semibold">Bluetooth 5.3</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Playback</span><span class="font-semibold">6 hrs (24 hrs with case)</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Charging</span><span class="font-semibold">USB-C</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Water resistance</span><span class="font-semibold">IPX4</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Warranty</span><span class="font-semibold">6 months</span></div>
            </div>
        </div>
    </section>

    {{-- Reviews --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-4">
        <h1 class="font-bold text-2xl">Customer reviews</h1>
        <h2 class="text-gray-500">4.5 out of 5 from 86 reviews</h2>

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
                <p class="text-sm">Sound is clear and they stay in my ears while running. Delivery was quick too.</p>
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
                <p class="text-sm">Battery lasts the whole day with the case. Noise cancellation is good for the price.</p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">S</div>
                    <div>
                        <h3 class="font-semibold">Sushmita T.</h3>
                        <span class="text-sm text-(--secondary)">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                        </span>
                    </div>
                </div>
                <p class="text-sm">Good for calls and music. The case is small and easy to carry.</p>
            </div>
        </div>
    </section>

    {{-- Related products --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-5">
        <h1 class="font-bold text-2xl">More from Tech Hub Nepal</h1>

        <div class="grid not-lg:grid-cols-2 lg:grid-cols-4 gap-3">

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-volume-high text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Bluetooth Speaker</h2>
                    <h2 class="text-sm">Location: Biratnagar</h2>
                    <h2 class="font-bold">NRP 2,800</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-clock text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Smart Watch Active</h2>
                    <h2 class="text-sm">Location: Biratnagar</h2>
                    <h2 class="font-bold">NRP 6,500</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-plug text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Fast Charger 30W</h2>
                    <h2 class="text-sm">Location: Biratnagar</h2>
                    <h2 class="font-bold">NRP 1,250</h2>
                </div>
            </div>

            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-battery-full text-3xl"></i></div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Power Bank 10000mAh</h2>
                    <h2 class="text-sm">Location: Biratnagar</h2>
                    <h2 class="font-bold">NRP 2,100</h2>
                </div>
            </div>
        </div>
    </section>

    {{-- Seller call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full height-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">
                    Sell your products on Reach Network.
                </h1>
                <h2 class="text-white">
                    Create a seller account and reach customers across Nepal.
                </h2>
            </div>
            <form action="" class="p-4 right-8 items-center flex">
                <button class="border-1 p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
