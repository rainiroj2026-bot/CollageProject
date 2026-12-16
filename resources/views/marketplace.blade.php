{{-- resources/views/marketplace.blade.php --}}
{{-- Static frontend demo: no controller, no database, no filters. --}}

<x-frontend-layout>

    {{-- Page title --}}
    <section class="w-full px-4 pt-6 sm:px-12 sm:pt-10 flex flex-col gap-1">
        <p class="text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-(--secondary)">Home</a> / Market place
        </p>
        <h1 class="font-bold text-2xl">Market place</h1>
        <h2 class="text-gray-500">Shop products from local sellers on Reach Network.</h2>
    </section>

    {{-- Products --}}
    <section class="w-full p-4 sm:p-12 flex flex-col gap-5">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

            {{-- Product 1 --}}
            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="relative">
                    <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-regular fa-image text-3xl"></i>
                    </div>
                    <button type="button" aria-label="Add to wishlist"
                            class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Handicrafts</span>
                    <h2 class="font-bold">Handwoven Dhaka Topi</h2>
                    <h2 class="text-sm">Himal Crafts</h2>
                    <h2 class="text-sm">Location: Kathmandu</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 1,350</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.8</span>
                    </div>
                    <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                </div>
            </div>

            {{-- Product 2 --}}
            <div class="relative flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="relative">
                    <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-regular fa-image text-3xl"></i>
                    </div>
                    <button type="button" aria-label="Add to wishlist"
                            class="absolute top-2 right-2 z-10 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Wireless Earbuds Pro</h2>
                    <h2 class="text-sm">Tech Hub Nepal</h2>
                    <h2 class="text-sm">Location: Biratnagar</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 4,990</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.5</span>
                    </div>
                    <a href="{{ route('product') }}"
                    class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black after:absolute after:inset-0">
                        View product
                    </a>
                </div>
            </div>

            {{-- Product 3 --}}
            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="relative">
                    <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-regular fa-image text-3xl"></i>
                    </div>
                    <button type="button" aria-label="Add to wishlist"
                            class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Clothing</span>
                    <h2 class="font-bold">Cotton Street Hoodie</h2>
                    <h2 class="text-sm">Stryde</h2>
                    <h2 class="text-sm">Location: Kathmandu</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 2,490</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                    </div>
                    <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                </div>
            </div>

            {{-- Product 4 --}}
            <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                <div class="relative">
                    <div class="h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-regular fa-image text-3xl"></i>
                    </div>
                    <button type="button" aria-label="Add to wishlist"
                            class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white flex items-center justify-center text-(--primary) hover:text-(--secondary)">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="flex flex-col px-3 gap-2">
                    <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Food &amp; Local</span>
                    <h2 class="font-bold">Organic Himalayan Honey 500g</h2>
                    <h2 class="text-sm">Koshi Farms</h2>
                    <h2 class="text-sm">Location: Dharan</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 890</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.9</span>
                    </div>
                    <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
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
