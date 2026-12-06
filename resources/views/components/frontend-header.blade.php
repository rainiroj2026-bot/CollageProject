<!DOCTYPE html>
<title>Service Network</title>
<style>

</style>
</head>
<body>

    <header>
        <section>

            <div class="h-20 w-full bg-white justify-between flex">

                <div class="p-5 px-20 flex gap-3 items-center">

                    <img
                        src="{{asset('photos/SNlogo.png')}}"
                        alt="SN logo"
                        class="w-12 h-12 object-contain"
                    >

                    <h1 class="text-xl font-bold text-(--primary)">
                        Service Network
                    </h1>

                </div>

                <div class="p-5 px-20">


                    <nav class="flex gap-5">
                        <a  href="{{ route('home') }}"
                            class="font-semibold text-(--primary)">
                            Home
                        </a>

                        <a  href="{{ route('marketplace') }}"
                            class="font-semibold text-(--primary)">
                            Market place
                        </a>

                        <a  href="{{ route('services') }}"
                            class="font-semibold text-(--primary)">
                            Services
                        </a>

                        <a  href="{{ route('feed') }}"
                            class="font-semibold text-(--primary)">
                            Feed
                        </a>
                    </nav>

                </div>

                <div class="p-5 px-20 flex gap-3">

                    <div>

                        <button class="border rounded-md px-4 py-1 hover:bg-black hover:text-white text-(--primary) font-semibold  ">
                            Login
                        </button>

                    </div>

                    <div>

                        <button class="bg-(--secondary) border rounded-md px-4 py-1 hover:bg-black hover:text-white text-white font-semibold  ">
                            Join as seller
                        </button>

                    </div>

                </div>

            </div>

            <div  class="h-50 w-full bg-(--primary)">

            </div>

        </section>
    </header>

</body>

