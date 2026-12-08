<x-frontend-layout>

    <section    class="m-3"
        id="page1">

        <div class="flex justify-center items-center m-3 gap-2 lg:m-10  flex-col lg:gap-7"
            id="">

            <div class="flex justify-center items-center flex-col">
                <h3
                    class="text-xl font-extrabold lg:text-4xl  lg:font-semibold py-3 px-3"
                    >
                    WHAT YOU SEARCH FOR ARE ALL IN HERE
                </h3>

            </div>

            <div
                class="relative w-full h-full flex flex-col  justify-center gap-3 items-center ">

                <div id="rectangle"
                    class="lg:absolute ">
                </div>

                <div
                    class="z-10 w-full h-full flex justify-center items-center sm:gap-4"
                    >

                    <a href="{{ route('marketplace') }}"
                        class="lg:relative absolute md:left-14 md:top-3 not-lg:left-7 not-lg:top-23 ">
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
                        class="lg:relative absolute md:left-64 md:top-3 not-lg:left-7 not-lg:top-23 ">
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
                        class="lg:relative absolute md:left-100 md:top-3 not-lg:left-7 not-lg:top-23 ">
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

        <div class="bg-amber-950 h-400">

        </div>

    </section>

    <section>

    </section>


</x-frontend-layout>
