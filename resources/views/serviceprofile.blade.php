{{-- resources/views/provider.blade.php --}}
{{-- Static frontend demo: no controller, no database, no follow/contact logic. --}}

<x-frontend-layout>

    {{-- Breadcrumb --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> /
            <a href="#" class="hover:text-(--secondary)">Services</a> /
            <span class="text-(--primary)">Temple Bell Boutique Hotel &amp; Spa</span>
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
                <div class="-mt-16 sm:-mt-20 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-(--primary) text-white border-4 border-white flex items-center justify-center text-3xl font-bold shrink-0">
                    TB
                </div>

                {{-- Name and details --}}
                <div class="flex flex-col gap-2 flex-1">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Service Provider</span>
                    <h1 class="font-bold text-2xl sm:text-3xl">Temple Bell Boutique Hotel &amp; Spa</h1>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500">
                        <span><i class="fa-solid fa-location-dot"></i> Pokhara</span>
                        <span>|</span>
                        <span><i class="fa-solid fa-star text-(--secondary)"></i> 4.8 (124 reviews)</span>
                        <span>|</span>
                        <span>Stay, Packages</span>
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
                    <h2 class="font-bold text-xl">2.4k</h2>
                    <h3 class="text-sm text-gray-500">Followers</h3>
                </div>
                <div class="p-4 border-x">
                    <h2 class="font-bold text-xl">48</h2>
                    <h3 class="text-sm text-gray-500">Posts</h3>
                </div>
                <div class="p-4">
                    <h2 class="font-bold text-xl">6</h2>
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
                    Temple Bell Boutique Hotel &amp; Spa offers relaxing and comfortable stays in Pokhara, with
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

                <div class="grid grid-cols-2 gap-3">

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-bed text-3xl"></i></div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>
                            <h2 class="font-bold">Deluxe Double Room</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 8,490 <span class="text-sm font-normal text-gray-500">/ night</span></h2>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-people-roof text-3xl"></i></div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>
                            <h2 class="font-bold">Family Suite</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 12,900 <span class="text-sm font-normal text-gray-500">/ night</span></h2>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-spa text-3xl"></i></div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Packages</span>
                            <h2 class="font-bold">Couple Spa Package</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 9,500 <span class="text-sm font-normal text-gray-500">/ couple</span></h2>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                        </div>
                    </div>

                    <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                        <div class="h-36 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400"><i class="fa-solid fa-tag text-3xl"></i></div>
                        <div class="flex flex-col px-3 gap-2">
                            <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Offers</span>
                            <h2 class="font-bold">Weekend Stay Offer</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 7,200 <span class="text-sm font-normal text-gray-500">/ night</span></h2>
                            </div>
                            <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Posts --}}
            <div class="flex flex-col gap-4">
                <h1 class="font-bold text-2xl">Latest posts</h1>

                <div class="shadow-lg rounded-md">
                    <div class="flex items-center gap-2 m-3 px-3">
                        <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TB</div>
                        <div>
                            <h2 class="font-semibold">Temple Bell Boutique Hotel &amp; Spa</h2>
                            <h2 class="text-sm text-gray-500">2 hours ago</h2>
                        </div>
                    </div>
                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            Deluxe Double Room is designed to provide a relaxing &amp; comfortable stay, featuring twin
                            beds with soft linens &amp; pillows for a restful sleep.
                        </h3>
                        <div class="h-64 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-bed text-6xl"></i>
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
                        <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TB</div>
                        <div>
                            <h2 class="font-semibold">Temple Bell Boutique Hotel &amp; Spa</h2>
                            <h2 class="text-sm text-gray-500">3 days ago</h2>
                        </div>
                    </div>
                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            Our weekend stay offer is live. Book two nights and enjoy a relaxing spa session.
                        </h3>
                        <div class="h-64 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-spa text-6xl"></i>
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
                <h1 class="font-bold text-2xl">Guest reviews</h1>
                <h2 class="text-gray-500 -mt-3">4.8 out of 5 from 124 reviews</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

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
