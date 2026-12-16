{{-- resources/views/services.blade.php --}}
{{-- Static frontend demo: no controller, no database, no working filters. --}}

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

                {{-- Stay --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-hotel text-3xl"></i>
                        <span class="absolute top-2 left-2 bg-(--secondary) text-white text-xs font-semibold px-2 py-1 rounded-xl">20% off</span>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Stay</span>
                        <h2 class="font-bold">Temple Bell Boutique Hotel &amp; Spa</h2>
                        <h2 class="text-sm">Location: Pokhara</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 8,490 <span class="text-sm font-normal text-gray-500">/ night</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.8</span>
                        </div>
                        <a href="{{route('service')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>

                {{-- Vehicle Rental --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-motorcycle text-3xl"></i>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Vehicle Rental</span>
                        <h2 class="font-bold">Royal Enfield Himalayan 411</h2>
                        <h2 class="text-sm">Location: Kathmandu</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 3,500 <span class="text-sm font-normal text-gray-500">/ day</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.6</span>
                        </div>
                        <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>

                {{-- Attractions --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-person-hiking text-3xl"></i>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Attractions</span>
                        <h2 class="font-bold">Sarangkot Sunrise Tour</h2>
                        <h2 class="text-sm">Location: Pokhara</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 1,800 <span class="text-sm font-normal text-gray-500">/ person</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.9</span>
                        </div>
                        <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>

                {{-- Packages --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-suitcase-rolling text-3xl"></i>
                        <span class="absolute top-2 left-2 bg-(--primary) text-white text-xs font-semibold px-2 py-1 rounded-xl">3 days</span>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Packages</span>
                        <h2 class="font-bold">Chitwan Jungle Safari Package</h2>
                        <h2 class="text-sm">Location: Chitwan</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 14,500 <span class="text-sm font-normal text-gray-500">/ person</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                        </div>
                        <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>

                {{-- Offers --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-tag text-3xl"></i>
                        <span class="absolute top-2 left-2 bg-(--secondary) text-white text-xs font-semibold px-2 py-1 rounded-xl">Ends Friday</span>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Offers</span>
                        <h2 class="font-bold">Weekend Homestay Deal</h2>
                        <h2 class="text-sm">Location: Dharan</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 2,200 <span class="text-sm font-normal text-gray-500">/ night</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.5</span>
                        </div>
                        <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>

                {{-- Vehicle Rental --}}
                <div class="flex flex-col p-3 rounded-md gap-3 shadow-lg hover:scale-102 transition-transform duration-300">
                    <div class="relative h-40 w-full rounded-t-md bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-car-side text-3xl"></i>
                    </div>
                    <div class="flex flex-col px-3 gap-2">
                        <span class="bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm self-start text-[var(--secondary)]">Vehicle Rental</span>
                        <h2 class="font-bold">SUV with Driver</h2>
                        <h2 class="text-sm">Location: Biratnagar</h2>
                        <div class="flex justify-between items-center">
                            <h2 class="font-bold">NRP 9,000 <span class="text-sm font-normal text-gray-500">/ day</span></h2>
                            <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.4</span>
                        </div>
                        <a href="#" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View details</a>
                    </div>
                </div>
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
