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
            <div class="shadow-lg p-2 rounded-lg hover:scale-102">
                <div class="flex justify-center p-3">
                    <img src="https://cdn2.blanxer.com/uploads/682feff88c633f25b4c7ce32/product_image-nothing-ear-white-9382.webp" alt="" class="h-50">
                </div>
                <div class="flex flex-col gap-3">
                    <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">Nothing Ear</h2>
                    <h2 class="text-sm">OLIZE STORE</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 23,000</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                    </div>
                    <a href="{{route('product')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                </div>
            </div>

            {{-- Product 2 --}}
            {{-- Product 2 --}}
            <div class="shadow-lg p-2 rounded-lg hover:scale-102">
                <div class="flex justify-center p-3">
                    <img src="https://static.wixstatic.com/media/0634c1_adc3cd1184104650b2b242260be306a8~mv2.jpg/v1/fill/w_884,h_1104,fp_0.50_0.50,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/file.jpg" alt="" class="h-50">
                </div>
                <div class="flex flex-col gap-3">
                    <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Clothing</span>
                    <h2 class="font-bold">HUBA Neuroline Jacket - Grey</h2>
                    <h2 class="text-sm">HUBA</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 4,100</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                    </div>
                    <a href="{{route('product')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                </div>
            </div>

            {{-- Product 3 --}}
            <div class="shadow-lg p-2 rounded-lg hover:scale-102">
                <div class="flex justify-center p-3">
                    <img src="https://api.laliformulations.com/media/products/IMG_8066.webp" alt="" class="h-50">
                </div>
                <div class="flex flex-col gap-4">
                    <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Beauty & care</span>
                    <h2 class="font-bold">Sea Ya! Pores Glacial Marine Clay Mask</h2>
                    <h2 class="text-sm">LALI</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 1,500</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                    </div>
                    <a href="{{route('product')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                </div>
            </div>

            {{-- Product 4 --}}
            <div class="shadow-lg p-2 rounded-lg hover:scale-102">
                <div class="flex justify-center p-3">
                    <img src="https://www.lg.com/np/images/microwave-ovens/md07541014/N01_medium01.jpg" alt="" class="h-50">
                </div>
                <div class="flex flex-col gap-3">
                    <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Electronics</span>
                    <h2 class="font-bold">LG 28L NeoChef™ Microwave Oven with Diet Fry™</h2>
                    <h2 class="text-sm">LG</h2>
                    <div class="flex justify-between items-center">
                        <h2 class="font-bold">NRP 45,000</h2>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                    </div>
                    <a href="{{route('product')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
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
