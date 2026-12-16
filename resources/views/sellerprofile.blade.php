{{-- resources/views/seller.blade.php --}}
{{-- Static frontend demo: no controller, no database, no follow/contact logic. --}}

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Market place</a> /
            <span class="text-(--primary)">Tech Hub Nepal</span>
        </p>
    </section>

    {{-- Profile header --}}
    <section class="w-full p-4 sm:px-12 sm:py-6">
        <div class="shadow-lg rounded-md overflow-hidden">

            {{-- Cover --}}
            <div class="h-40 sm:h-56 w-full bg-gray-200 flex items-center justify-center text-gray-400">
                <i class="fa-solid fa-image text-5xl"></i>
            </div>

            <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-end gap-4">

                {{-- Avatar --}}
                <div class="-mt-16 sm:-mt-20 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-(--secondary) text-white border-4 border-white flex items-center justify-center text-3xl font-bold shrink-0">
                    TH
                </div>

                {{-- Name and details --}}
                <div class="flex flex-col gap-2 flex-1">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Marketplace Seller</span>
                    <h1 class="font-bold text-2xl sm:text-3xl">Tech Hub Nepal</h1>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                        <span><i class="fa-solid fa-location-dot"></i> Biratnagar</span>
                        <span>|</span>
                        <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.5 (312 reviews)</span>
                        <span>|</span>
                        <span>Electronics</span>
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
                    <h2 class="font-bold text-xl">1.8k</h2>
                    <h3 class="text-sm text-gray-500">Followers</h3>
                </div>
                <div class="p-4 border-x">
                    <h2 class="font-bold text-xl">36</h2>
                    <h3 class="text-sm text-gray-500">Posts</h3>
                </div>
                <div class="p-4">
                    <h2 class="font-bold text-xl">24</h2>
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
                    Tech Hub Nepal sells everyday gadgets and accessories, from earbuds and speakers to chargers
                    and smart watches, with delivery across Nepal.
                </p>
            </div>

            <div class="shadow-lg rounded-md p-4 flex flex-col gap-3">
                <h2 class="font-bold text-xl">Shop info</h2>
                <div class="flex flex-col gap-3 text-sm">
                    <span><i class="fa-solid fa-location-dot w-5 text-(--secondary)"></i> Main Road, Biratnagar</span>
                    <span><i class="fa-solid fa-phone w-5 text-(--secondary)"></i> +977 98XXXXXXXX</span>
                    <span><i class="fa-solid fa-envelope w-5 text-(--secondary)"></i> hello@techhub.example</span>
                    <span><i class="fa-solid fa-clock w-5 text-(--secondary)"></i> Sun - Fri, 9 AM - 7 PM</span>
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

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-headphones text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Wireless Earbuds Pro</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 4,990</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.5</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-volume-high text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Bluetooth Speaker</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 2,800</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.3</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-clock text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Smart Watch Active</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 6,500</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.6</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-plug text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Fast Charger 30W</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 1,250</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.4</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-battery-full text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Power Bank 10000mAh</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 2,100</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.5</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="relative">
                            <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-computer-mouse text-3xl"></i></div>
                            <button type="button" aria-label="Add to wishlist" class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)"><i class="fa-regular fa-heart"></i></button>
                        </div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                            <h2 class="font-bold">Wireless Mouse</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 990</h2>
                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.2</span>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Posts --}}
            <div class="flex flex-col gap-4">
                <h1 class="font-bold text-2xl">Latest posts</h1>

                <div class="shadow-lg rounded-md">
                    <div class="flex items-center gap-2 m-3 px-3">
                        <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">TH</div>
                        <div>
                            <h2 class="font-semibold">Tech Hub Nepal</h2>
                            <h2 class="text-sm text-gray-500">5 hours ago</h2>
                        </div>
                    </div>
                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            New arrival: Wireless Earbuds Pro with noise cancellation and up to 24 hours of playback
                            with the charging case. Now available for NRP 4,990.
                        </h3>
                        <div class="h-64 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-headphones text-6xl"></i>
                        </div>
                    </div>
                    <div class="flex gap-5 px-5 pb-4 text-sm text-gray-500">
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                    </div>
                </div>

                <div class="shadow-lg rounded-md">
                    <div class="flex items-center gap-2 m-3 px-3">
                        <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">TH</div>
                        <div>
                            <h2 class="font-semibold">Tech Hub Nepal</h2>
                            <h2 class="text-sm text-gray-500">4 days ago</h2>
                        </div>
                    </div>
                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            Restocked: 30W fast chargers and 10000mAh power banks. Order today and get delivery
                            anywhere in Nepal.
                        </h3>
                        <div class="h-64 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-plug text-6xl"></i>
                        </div>
                    </div>
                    <div class="flex gap-5 px-5 pb-4 text-sm text-gray-500">
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                    </div>
                </div>
            </div>

            {{-- Reviews --}}
            <div class="flex flex-col gap-4">
                <h1 class="font-bold text-2xl">Customer reviews</h1>
                <h2 class="text-gray-500 -mt-3">4.5 out of 5 from 312 reviews</h2>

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
                        <p class="text-sm">Fast delivery and the product matched the photos. Seller replied quickly to my questions.</p>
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
                        <p class="text-sm">Good prices and genuine products. Packaging was neat and secure.</p>
                    </div>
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
