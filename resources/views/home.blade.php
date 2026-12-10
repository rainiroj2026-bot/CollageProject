<x-frontend-layout>

    <section class="w-full relative" id="page1">

        <div class="flex justify-center items-center mx-3 gap-2 lg:mx-10 flex-col lg:gap-7 p-3">

            <div class="relative flex justify-center items-center flex-col py-3">
                <h3
                    class="text-xl font-extrabold lg:text-4xl  lg:font-semibold py-3 px-3"
                    >
                    WHAT YOU SEARCH FOR ARE ALL IN HERE
                </h3>

            </div>

            <div
                class=" w-full h-full flex flex-col  justify-center gap-3 items-center ">

                <div id="rectangle"
                    class="rounded-lg">

                    <div
                        class="grid grid-cols-1 lg:grid-cols-3 z-10 w-full h-full justify-center items-center sm:gap-4 p-6 gap-3"
                        >

                        <a href="{{ route('marketplace') }}"
                            class="col-start-1 row-start-1 lg:col-auto lg:row-auto">
                            <div id="box1"
                                class=" flex flex-col object-contain border-2">

                                <img src="https://th.bing.com/th/id/OIP.yBq418sXGkQdHf2-29sRTgHaEK?w=281&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt=""
                                    class="object-contain rounded-t-md h-50 p-1 ">

                                <h4 class="p-1 text-lg font-semibold"
                                    >Market place
                                </h4>

                                <p class="p-1"
                                    >
                                    Discover, buy, and sell products across a wide range of categories, all in one place.
                                </p>
                            </div>
                        </a>

                        <a href="{{ route('services') }}"
                            class="col-start-1 row-start-1 lg:col-auto lg:row-auto">
                            <div id="box2"
                                class="flex flex-col object-contain border-2">

                                <img src="https://th.bing.com/th/id/OIP.pdk1rS4FDNLyLqFY9foGaQHaG6?w=197&h=185&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt=""
                                    class="object-contain rounded-t-md h-50 p-1 ">

                                <h4 class="p-2 text-lg font-semibold"
                                    >Services
                                </h4>

                                <p class="p-1"
                                    >
                                    Find skilled professionals and reliable services to meet your everyday needs.
                                </p>
                            </div>
                        </a>

                        <a href="{{ route('feed') }}"
                            class="col-start-1 row-start-1 lg:col-auto lg:row-auto">
                            <div id="box3"
                                class="flex flex-col object-contain border-2">

                                <img src="https://th.bing.com/th/id/OIP.cMQsJx71vCoP6ky26p0POAHaE8?w=219&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt=""
                                    class="object-contain rounded-t-md h-50 p-1 ">

                                <h4 class="p-2 text-lg font-semibold"
                                    >Feed
                                </h4>

                                <p class="p-1"
                                    >
                                    Stay connected, share updates, explore ideas, and discover what's happening in your community.
                                </p>
                            </div>
                        </a>

                    </div>
                </div>



            </div>

        </div>

        <div id="aww">

        </div>

    </section>

    <section class="w-full p-12  flex flex-col" id="">

        <div class="p-4 flex flex-col gap-5 object-contain">
            <h1 class="font-bold text-2xl">
                Browse by categories
            </h1>

            <div class="flex not-lg:grid not-lg:grid-cols-3 gap-3">
                <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

                <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>

               <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays, Homestays </h2>
                </div>

                <div class="shadow-lg rounded-md"
                    id="categorybox">
                    <h2 class="px-2 font-semibold text-lg">Stay</h2>
                    <h2 class="px-2 text-sm">Hotels, Homestays,...</h2>
                </div>
            </div>

        </div>

        <div class="p-4 flex flex-col gap-5 object-contain">
            <h1 class="font-bold text-2xl">
                Featured Listings
            </h1>

            <div class="flex not-lg:grid-cols-2 gap-3">

            </div>

        </div>
    </section>


</x-frontend-layout>
