<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Service Network</title>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/ScrollTrigger.min.js"></script>
    <script>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])
</head>
<body>

    <x-frontend-header/>

    <main>
        {{ $slot }}
    </main>

    <x-frontend-footer/>

</body>
</html>
