<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])
</head>
<body>
    <section class="bg-(--primary)">
        <div class="h-full w-full sm:w-full sm:h-full lg:h-full lg:w-full grid not-lg:grid-cols-1 lg:grid-cols-3 lg:px-20">
            <div class="col-span-1">
                <div class="flex items-center">
                    <img
                        src="{{asset('photos/R&N_logo.png')}}"
                        alt="RN logo"
                        class="w-14 h-14 p-2 lg:w-16 lg:h-16 object-contain"
                    >
                    <h1 class="lg:text-xl p-2 font-bold text-white">
                        Reach Network
                    </h1>
                </div>
                <div class="flex px-3">
                    <h2 class="text-white">A flatform for everyone and everything. Search what you need and want.</h2>
                </div>
                <div>
                    <div class="p-4 flex gap-3">
                        <a href="#" aria-label="Facebook"
                            class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center bg-white hover:bg-[var(--secondary)]">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Instagram"
                           class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center bg-white hover:bg-[var(--secondary)] ">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="WhatsApp"
                            class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center bg-white  hover:bg-[var(--secondary)]">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="#" aria-label="YouTube"
                            class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center bg-white  hover:bg-[var(--secondary)]">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        </div>
                </div>
            </div>

            <div class="col-span-2 flex justify-around">
                <div class="p-3">
                    <h3 class="text-xl text-gray-500 font-semibold">Explore</h3>
                    <div class="flex flex-col gap-3 py-3">
                        <a href="" class="text-white">Stay</a>
                        <a href="" class="text-white">Vehicle Rental</a>
                        <a href="" class="text-white">Offers</a>
                        <a href="" class="text-white">Attraction</a>
                        <a href="" class="text-white">Packages</a>
                        <a href="" class="text-white">Marketplace</a>
                        <a href="" class="text-white">Feed</a>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="text-xl text-gray-500 font-semibold">For sellers & Service providers</h3>
                    <div class="flex flex-col gap-3 py-3">
                        <a href="" class="text-white">Join & get a role</a>
                        <a href="" class="text-white">Terms & conditions</a>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="text-xl text-gray-500 font-semibold">Policies</h3>
                    <div class="flex flex-col gap-3 py-3">
                        <a href="" class="text-white">Terms</a>
                        <a href="" class="text-white">Privacy</a>
                        <a href="" class="text-white">Cookie</a>
                    </div>
                </div>
            </div>


        </div>
        <hr class="border-white/20">

        <div class="flex justify-between items-center px-20 py-5">
            <p class="text-white/60 text-sm">
                © 2026 Reach Network. All rights reserved.
        </p>


        </div>
    </section>
</body>
</html>
