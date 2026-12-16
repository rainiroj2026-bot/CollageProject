{{-- resources/views/feed.blade.php --}}
{{-- Static frontend demo: no controller, no database, no like/comment logic. --}}

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="#" class="hover:text-(--secondary)">Home</a> / Feed
        </p>
        <h1 class="font-bold text-2xl">Feed</h1>
        <h2 class="text-gray-500">Latest posts from sellers and service providers you can follow.</h2>
    </section>

    {{-- Feed + sidebar --}}
    <section class="w-full p-4 sm:p-12 grid not-lg:grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Posts --}}
        <div class="lg:col-span-2 flex flex-col gap-5">

            {{-- Post 1: service provider --}}
            <a href="{{route('serviceprofile')}}">
                <div class="shadow-lg rounded-md">
                    <div class="flex px-3 justify-between items-center">
                        <div class="flex items-center gap-2 m-2">
                            <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TB</div>
                            <div>
                                <h2 class="font-semibold">Temple Bell Boutique Hotel &amp; Spa</h2>
                                <h2 class="text-sm text-gray-500">Service Provider &middot; 2 hours ago</h2>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>

                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            Deluxe Double Room is designed to provide a relaxing &amp; comfortable stay, featuring twin beds
                            with soft linens &amp; pillows for a restful sleep. A cosy living area with warm lighting offers
                            the perfect spot to unwind.
                        </h3>
                        <div class="h-72 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-bed text-6xl"></i>
                        </div>
                    </div>

                    <div class="flex justify-between items-center px-5 pb-4 text-sm">
                        <div class="flex gap-5 text-gray-500">
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                        </div>
                        <a href="#" class="font-semibold text-(--secondary) hover:text-black">View profile</a>
                    </div>
                </div>
            </a>

            {{-- Post 2: marketplace seller --}}
            <a href="{{route('sellerprofile')}}">
                <div class="shadow-lg rounded-md">
                    <div class="flex px-3 justify-between items-center">
                        <div class="flex items-center gap-2 m-2">
                            <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">TH</div>
                            <div>
                                <h2 class="font-semibold">Tech Hub Nepal</h2>
                                <h2 class="text-sm text-gray-500">Marketplace seller &middot; 5 hours ago</h2>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>

                    <div class="p-3 flex flex-col gap-3">
                        <h3>
                            New arrival: Wireless Earbuds Pro with noise cancellation and up to 24 hours of playback with
                            the charging case. Now available for NRP 4,990.
                        </h3>
                        <div class="h-72 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-headphones text-6xl"></i>
                        </div>
                    </div>

                    <div class="flex justify-between items-center px-5 pb-4 text-sm">
                        <div class="flex gap-5 text-gray-500">
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                            <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                        </div>
                        <a href="#" class="font-semibold text-(--secondary) hover:text-black">View profile</a>
                    </div>
                </div>
            </a>

            {{-- Post 3: marketplace seller --}}
            <div class="shadow-lg rounded-md">
                <div class="flex px-3 justify-between items-center">
                    <div class="flex items-center gap-2 m-2">
                        <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">HC</div>
                        <div>
                            <h2 class="font-semibold">Himal Crafts</h2>
                            <h2 class="text-sm text-gray-500">Marketplace seller &middot; Yesterday</h2>
                        </div>
                    </div>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>

                <div class="p-3 flex flex-col gap-3">
                    <h3>
                        Our handwoven Dhaka topis are back in stock. Each piece is made by local weavers in Kathmandu.
                    </h3>
                    <div class="h-72 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-hat-cowboy text-6xl"></i>
                    </div>
                </div>

                <div class="flex justify-between items-center px-5 pb-4 text-sm">
                    <div class="flex gap-5 text-gray-500">
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                    </div>
                    <a href="#" class="font-semibold text-(--secondary) hover:text-black">View profile</a>
                </div>
            </div>

            {{-- Post 4: service provider --}}
            <div class="shadow-lg rounded-md">
                <div class="flex px-3 justify-between items-center">
                    <div class="flex items-center gap-2 m-2">
                        <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">CS</div>
                        <div>
                            <h2 class="font-semibold">Chitwan Safari Co.</h2>
                            <h2 class="text-sm text-gray-500">Service Provider &middot; 2 days ago</h2>
                        </div>
                    </div>
                    <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                </div>

                <div class="p-3 flex flex-col gap-3">
                    <h3>
                        Our 3-day jungle safari package is open for bookings. Includes stay, meals and guided walks.
                    </h3>
                    <div class="h-72 w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-tree text-6xl"></i>
                    </div>
                </div>

                <div class="flex justify-between items-center px-5 pb-4 text-sm">
                    <div class="flex gap-5 text-gray-500">
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                        <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                    </div>
                    <a href="#" class="font-semibold text-(--secondary) hover:text-black">View profile</a>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="col-span-1">
            <div class="lg:sticky lg:top-4 flex flex-col gap-3">
                <h2 class="font-bold text-xl">Accounts to follow</h2>

                <div class="flex flex-col gap-4 shadow-lg rounded-lg p-4">

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">KF</div>
                            <div>
                                <h3 class="font-semibold">Koshi Farms</h3>
                                <h4 class="text-sm text-gray-500">Marketplace seller</h4>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">ST</div>
                            <div>
                                <h3 class="font-semibold">Stryde</h3>
                                <h4 class="text-sm text-gray-500">Marketplace seller</h4>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">RE</div>
                            <div>
                                <h3 class="font-semibold">Rapti Rentals</h3>
                                <h4 class="text-sm text-gray-500">Service Provider</h4>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-full bg-(--secondary) text-white flex items-center justify-center font-bold">LT</div>
                            <div>
                                <h3 class="font-semibold">Legendary Toys</h3>
                                <h4 class="text-sm text-gray-500">Marketplace seller</h4>
                            </div>
                        </div>
                        <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    {{-- Join call to action --}}
    <section class="w-full p-4 sm:p-12 flex flex-col">
        <div class="bg-[var(--secondary)] w-full height-full rounded-xl flex justify-between">
            <div class="flex flex-col justify-center p-6">
                <h1 class="font-bold text-2xl text-white">
                    Join as seller or service provider and expand your business.
                </h1>
                <h2 class="text-white">
                    Pick a role for your business and join in with RN.
                </h2>
            </div>
            <form action="" class="p-4 right-8 items-center flex">
                <button class="border-1 p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
