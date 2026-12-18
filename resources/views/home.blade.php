<x-frontend-layout>



    <section class="w-full p-4 sm:p-12 flex flex-col" id="">

        <div class="p-2 sm:p-4 flex flex-col gap-5 object-contain">
            <h1 class="font-bold text-2xl">
                Browse by categories
            </h1>

            <div class="flex not-lg:grid not-lg:grid-cols-3 gap-3">
                <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

               <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays, Homestays </h2>
                </div>

                <div class="shadow-lg rounded-md hover:scale-102"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>
            </div>

        </div>

        <div class="p-2 sm:p-4 flex flex-col gap-5 object-contain">
            <h1 class="font-bold text-2xl">
                Featured Listings
            </h1>

            <div class="flex not-lg:grid-cols-2 gap-3 ">
                <div class="not-lg:grid not-lg:grid-cols-2 flex gap-3 ">
                    <div class="shadow-lg p-2 rounded-lg lg:w-70 hover:scale-102">
                        <div class="flex justify-center p-3">
                            <img src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/671180033.jpg?k=8afcdc084d2fd3fc0fe115f8758ad76c45c2becbbc06ae57bbef3de12c2098c8&o=" alt="" class="h-50">
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Stay</span>
                            <h2 class="font-bold">Deluxe Double Room</h2>
                            <h2 class="text-sm">Location: Pokhara</h2>
                            <h2 class="text-sm">Temple Bell Boutique Hotel & Spa</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 8,490</h2>

                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                            </div>
                            <a href="{{route('service')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="shadow-lg p-2 rounded-lg lg:w-70 hover:scale-102">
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

                    <div class="shadow-lg p-2 rounded-lg lg:w-70 hover:scale-102">
                        <div class="flex justify-center p-3">
                            <img src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/671180033.jpg?k=8afcdc084d2fd3fc0fe115f8758ad76c45c2becbbc06ae57bbef3de12c2098c8&o=" alt="" class="h-50">
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="self-start bg-[var(--secondary)]/30 px-2 rounded-xl font-bold text-sm text-[var(--secondary)]">Stay</span>
                            <h2 class="font-bold">Deluxe Double Room</h2>
                            <h2 class="text-sm">Location: Pokhara</h2>
                            <h2 class="text-sm">Temple Bell Boutique Hotel & Spa</h2>
                            <div class="flex justify-between items-center">
                                <h2 class="font-bold">NRP 8,490</h2>

                                <span class="text-sm text-gray-500"><i class="fa-solid fa-star text-(--secondary)"></i> 4.7</span>
                            </div>
                            <a href="{{route('product')}}" class="text-center border rounded-md px-2 py-1 font-semibold text-(--primary) hover:text-white hover:bg-black">View product</a>
                        </div>
                    </div>

                    <div class="shadow-lg p-2 rounded-lg lg:w-70 hover:scale-102">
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
                </div>
            </div>

        </div>
    </section>

    <section class="w-full p-4 sm:p-12 flex flex-col" id="">
        <h1 class="font-bold text-2xl">
            From the feed
        </h1>
        <h2 class="text-gray-500">
            Sellers and service prodivers you would like to visit.
        </h2>
        <div class="grid-cols-3 not-lg:grid-cols-1 grid gap-2 ">


            <div class="col-span-2">
                <div class="shadow-lg col-span-2 hover:scale-102 transition-transform duration-300">
                    <div class=" gap-2 justify-between ">
                        <div class="flex px-3 justify-between items-center">
                            <div class="flex m-2">
                                <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                                <div>
                                    <h2 class="px-2 font-semibold">Deluxe Double Room</h2>
                                    <h2 class="px-2">Temple Bell Boutique Hotel & Spa</h2>
                                </div>
                            </div>
                            <form action="" class="p-4 right-8">
                                <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                            </form>
                        </div>
                        <div class=" p-3">
                            <h3>
                                Deluxe Double Room is designed to provide a relaxing & comfortable stay, featuring twin beds with soft linens & pillows for a restful sleep. A cosy living area with warm lighting offers the perfect spot to unwind.
                            </h3>
                            <img src="https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-1440.avif" alt="" class="rounded-md h-120 ">
                        </div>
                    </div>
                </div>

                <div class="shadow-lg col-span-2 hover:scale-102 transition-transform duration-300">
                    <div class=" gap-2 justify-between ">
                        <div class="flex px-3 justify-between items-center">
                            <div class="flex m-2">
                                <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                                <div>
                                    <h2 class="px-2 font-semibold">Deluxe Double Room</h2>
                                    <h2 class="px-2">Temple Bell Boutique Hotel & Spa</h2>
                                </div>
                            </div>
                            <form action="" class="p-4 right-8">
                                <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                            </form>
                        </div>
                        <div class=" p-3">
                            <h3>
                                Deluxe Double Room is designed to provide a relaxing & comfortable stay, featuring twin beds with soft linens & pillows for a restful sleep. A cosy living area with warm lighting offers the perfect spot to unwind.
                            </h3>
                            <img src="https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-1440.avif" alt="" class="rounded-md h-120 ">
                        </div>
                    </div>
                </div>

                <div class="shadow-lg col-span-2 hover:scale-102 transition-transform duration-300">
                    <div class=" gap-2 justify-between ">
                        <div class="flex px-3 justify-between items-center">
                            <div class="flex m-2">
                                <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                                <div>
                                    <h2 class="px-2 font-semibold">Deluxe Double Room</h2>
                                    <h2 class="px-2">Temple Bell Boutique Hotel & Spa</h2>
                                </div>
                            </div>
                            <form action="" class="p-4 right-8">
                                <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                            </form>
                        </div>
                        <div class=" p-3">
                            <h3>
                                Deluxe Double Room is designed to provide a relaxing & comfortable stay, featuring twin beds with soft linens & pillows for a restful sleep. A cosy living area with warm lighting offers the perfect spot to unwind.
                            </h3>
                            <img src="https://www.templebellnepal.com/media/rooms/deluxe-double/deluxe-double-2026-01-1440.avif" alt="" class="rounded-md h-120 ">
                        </div>
                    </div>
                </div>




            </div>
            <div class="w-full col-span-1 ">
                <h2 class="font-bold text-xl flex p-4">Accounts to follow</h2>

                <div class="flex flex-col gap-2 shadow-lg rounded-lg">
                    <div class="px-3 flex gap-2  rounded-lg">
                        <div>
                            <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                            <div>
                                <h3 class="font-semibold">Temple Bell Boutique Hotel & Spa</h3>
                                <h4 class="text-gray-500">Service Provider</h4>
                            </div>
                        </div>
                        <form action="" class="p-4 right-8">
                            <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                        </form>
                    </div>
                    <div class="px-3 flex gap-2  rounded-lg">
                        <div>
                            <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                            <div>
                                <h3 class="font-semibold">Temple Bell Boutique Hotel & Spa</h3>
                                <h4 class="text-gray-500">Service Provider</h4>
                            </div>
                        </div>
                        <form action="" class="p-4 right-8">
                            <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                        </form>
                    </div>
                    <div class="px-3 flex gap-2 rounded-lg">
                        <div>
                            <img src="https://th.bing.com/th/id/OIP.fQuso2NqyuKSmkCvkUnwCgHaE8?w=296&h=197&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="" class="h-10 w-10 rounded-full">
                            <div>
                                <h3 class="font-semibold">Temple Bell Boutique Hotel & Spa</h3>
                                <h4 class="text-gray-500">Service Provider</h4>
                            </div>
                        </div>
                        <form action="" class="p-4 right-8">
                            <button class="border-1 p-1 rounded-md font-semibold hover:text-white hover:bg-black">Follow</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="w-full p-4 sm:p-12 flex flex-col" id="">
        <div class="bg-[var(--secondary)] w-full height-full rounded-xl flex justify-between">
            <div class="">
                <div class=" flex flex-col justify-center p-6 ">
                    <h1 class="font-bold text-2xl text-white">
                        Join as seller or service provider and expand your business.
                    </h1>
                    <h2 class="text-white ">
                        Pick a role for your business and join in with RN.
                    </h2>
                </div>
            </div>
            <form action="" class="p-4 right-8 items-center flex">
                <button class="border-1 p-1 rounded-md font-semibold bg-white text-[var(--secondary)] hover:text-white hover:bg-[var(--primary)]">Join now</button>
            </form>
        </div>
    </section>

</x-frontend-layout>
