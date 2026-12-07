<!DOCTYPE html>
<title>Service Network</title>
<style>

</style>
</head>
<body>

    <header class=" ">
        <section  id="first">

            <div class="h-30 gap-3 lg:h-20 w-full bg-white justify-between flex ">

                <div class="lg:p-5 lg:px-20 flex lg:gap-3 items-center">

                    <img
                        src="{{asset('photos/SNlogo.png')}}"
                        alt="SN logo"
                        class="w-12 h-12 p-2 lg:w-12 lg:h-12 object-contain"
                    >

                    <h1 class="lg:text-xl font-bold text-(--primary)">
                        Service Network
                    </h1>

                </div>

                <div class="flex-1 min-w-0 items-center justify-center p-2 px-2 sm:flex-none sm:p-5 sm:px-20 lg:flex-none lg:p-5 lg:px-20">

                    <nav class="flex flex-row flex-nowrap items-center justify-center gap-3 sm:gap-4 lg:gap-5">
                        <a href="{{ route('home') }}"
                        class="font-semibold text-sm lg:text-base whitespace-nowrap text-(--primary) hover:text-(--secondary)">
                            Home
                        </a>

                        <a href="{{ route('marketplace') }}"
                        class="font-semibold text-sm lg:text-base whitespace-nowrap text-(--primary) hover:text-(--secondary)">
                            Market place
                        </a>

                        <a href="{{ route('services') }}"
                        class="font-semibold text-sm lg:text-base whitespace-nowrap text-(--primary) hover:text-(--secondary)">
                            Services
                        </a>

                        <a href="{{ route('feed') }}"
                        class="font-semibold text-sm lg:text-base whitespace-nowrap text-(--primary) hover:text-(--secondary)">
                            Feed
                        </a>
                    </nav>

                </div>

                <div class="p-5 gap-3 px-5 lg:p-5 lg:px-20 flex lg:gap-3 items-center">

                    <div>

                        <button class="border rounded-md px-2 py-1 lg:px-4 lg:py-1 hover:bg-black hover:text-white text-(--primary) font-semibold  ">
                            Register
                        </button>

                    </div>



                </div>

            </div>



            <div  class="h-full w-full sm:w-full sm:h-full lg:h-full lg:w-full bg-(--primary)">

                <div class="p-5 px-12">

                    <h1
                        class="text-4xl text-white font-extrabold ">
                        Find services, local shops and follow the people behind them.
                    </h1>

                    <h2
                        class="text-lg text-white py-3">
                        The place where the visionaries can move their steps futher.
                    </h2>


                    <form class="max-w-xl w-full py-4">
                        <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
                        <div class="relative bg-white rounded-lg">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                            </div>


                            <input type="search" id="search" class=" block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Search" required />


                            <button type="button" class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none bg-(--secondary) hover:bg-black hover:text-white">Search</button>
                        </div>
                    </form>

                </div>

            </div>

        </section>
    </header>

</body>

