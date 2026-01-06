<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>BookShop - Bộ sách</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
     

    {{-- Navigation --}}
    @include('layouts.navbar')

    <main class="content">
        @yield('content')
    </main>

</body>
</html>
