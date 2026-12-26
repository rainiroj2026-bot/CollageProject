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
    <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: "#0B2646",
            brand: "#C2410C",
            "brand-soft": "#FDE8DC",
            page: "#FAF9F5",
            placeholder: "#DDE2EE",
          },
          fontFamily: { sans: ["Inter", "system-ui", "sans-serif"] },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    /* Move this into style.css if you prefer a separate file */
    body { font-family: "Inter", system-ui, sans-serif; background: #FAF9F5; color: #0B2646; }
    .card { background: #fff; border: 1px solid #E8E8EA; border-radius: 16px; }
    .btn-outline { border: 1px solid #E2E4EA; border-radius: 10px; background: #fff; transition: background .15s; }
    .btn-outline:hover { background: #F3F4F8; }
    :focus-visible { outline: 2px solid #C2410C; outline-offset: 2px; }
  </style>
</head>
<body>

    <x-frontend-header/>

    <main>
        {{ $slot }}
    </main>

    <x-frontend-footer/>

</body>
</html>
