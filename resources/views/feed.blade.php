{{-- resources/views/feed.blade.php --}}
{{-- Static frontend demo: no controller, no database, no like/comment logic. --}}

@php
    $posts = [
        [
            'url' => route('serviceprofile'),
            'name' => 'Temple Bell Boutique Hotel & Spa',
            'time' => 'Service provider .13 hours ago',
            'text' => 'Deluxe Double Room is designed to provide a relaxing &amp; comfortable   stay, featuring twin beds
            with soft linens &amp; pillows for a restful sleep. A cosy living area with warm lighting offers the perfect spot to unwind.',
            'image' => 'https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-2048.avif',
        ],
        [
            'url' => route('sellerprofile'),
            'name' => 'Oliz Store',
            'time' => 'Seller .5 hours ago',
            'text' => 'Back in stock! 🔥 Nothing Phone (3a) in white is available again for NRP 52,000, and the CMF Watch Pro 2 is now NRP 11,999. Limited units, so message us or visit the store in Kathmandu to reserve yours. Delivery available across Nepal. 📦',
            'image' => 'https://cdn.shopify.com/s/files/1/0585/2479/5086/files/0000s_0004_Phone-3a-white.png?v=1753757233&width=288&height=288&crop=center',
        ],
        [
            'url' => 'null',
            'name' => 'Royal Enfield Himalayan 411',
            'time' => 'Seller .3 hours ago',
            'text' => 'Now available for rent: Royal Enfield Himalayan 411 in Kathmandu for NRP 2,100 per day. Rated 4.6 by riders. Message us to book your dates.',
            'image' => 'https://th.bing.com/th/id/OIP.Fzpe2EPimQiQmwpu2MhUIAHaE8?w=275&h=183&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3',
        ],
        [
            'url' => route('sellerprofile'),
            'name' => 'Oliz Store',
            'time' => 'Seller .5 hours ago',
            'text' => 'New arrival: Nothing Ear with 45dB hybrid noise cancellation and up to 40.5 hours of playback with the case. Now available for NRP 23,000.',
            'image' => 'https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp',
        ],
    ];
@endphp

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
            @foreach ($posts as $post)
                    <div class="shadow-lg rounded-md">
                        <div class="flex px-3 justify-between items-center">
                            <div class="flex items-center gap-2 m-2">
                                <div class="h-10 w-10 rounded-full bg-(--primary) text-white flex items-center justify-center font-bold">TB</div>
                                <div>
                                    <h2 class="font-semibold">{{$post['name']}}</h2>
                                    <h2 class="text-sm text-gray-500">{{$post['time']}}</h2>
                                </div>
                            </div>
                            <button type="button" class="border rounded-md px-3 py-1 text-sm font-semibold text-(--primary) hover:text-white hover:bg-black">Follow</button>
                        </div>

                        <div class="p-3 flex flex-col gap-3">
                            <h3>
                                {{$post['text']}}
                            </h3>
                            <div class="h-64 w-full rounded-md bg-gray-100 flex items-center justify-center text-gray-300 overflow-hidden">
                                @if ($post['image'])
                                    <img src="{{ $post['image'] }}" alt="" class="h-full w-full object-contain">
                                @else
                                    <i class="fa-solid {{ $post['icon'] }} text-6xl"></i>
                                @endif
                            </div>
                        </div>

                        <div class="flex justify-between items-center px-5 pb-4 text-sm">
                            <div class="flex gap-5 text-gray-500">
                                <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-heart"></i> Like</button>
                                <button type="button" class="hover:text-(--secondary)"><i class="fa-regular fa-comment"></i> Comment</button>
                                <button type="button" class="hover:text-(--secondary)"><i class="fa-solid fa-share"></i> Share</button>
                            </div>
                            <a href="{{$post['url']}}" class="font-semibold text-(--secondary) hover:text-black">View profile</a>
                        </div>
                    </div>
            @endforeach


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
