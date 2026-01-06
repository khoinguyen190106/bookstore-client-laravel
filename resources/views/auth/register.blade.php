<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký - BookShop</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-gray-100">

    <!-- ================= HEADER ================= -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between py-4 px-4">

            <!-- Logo -->
            <a href="/" class="text-3xl font-bold text-blue-600 tracking-wide">BookShop</a>

            <!-- Search -->
            <form action="{{ route('search') }}" method="GET" class="flex w-1/2 max-w-md">
                <input type="text" name="keyword" placeholder="Tìm kiếm sách..."
                    class="w-full border border-gray-300 px-4 py-2 rounded-l-lg focus:ring focus:ring-blue-200"
                    required>
                <button class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700">
                    Tìm
                </button>
            </form>

            <!-- Cart -->
            <div>
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600">
                    <i class="fa fa-shopping-cart text-2xl"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- ================= MENU ================= -->
    <nav class="bg-gray-800 relative z-40">
        <ul class="flex justify-center space-x-10 text-white py-3 text-lg">

            <li><a href="/" class="hover:text-yellow-300">Trang chủ</a></li>

            <li class="relative" x-data="{ open:false }">
                <button @click="open=!open" class="hover:text-yellow-300 flex items-center gap-1">
                    Sách <i class="fa fa-caret-down text-xs"></i>
                </button>

                <ul x-show="open" @click.away="open=false" x-transition.origin.top
                    class="absolute top-full bg-white text-gray-700 w-48 rounded shadow-lg mt-2 z-50">
                    @foreach ($categories as $cat)
                    <li>
                        <a href="{{ route('category.show', $cat->slug) }}"
                           class="block px-3 py-2 hover:bg-gray-100">
                           {{ $cat->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </li>

            <li><a href="{{ route('about') }}" class="hover:text-yellow-300">Giới thiệu</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-yellow-300">Liên hệ</a></li>

        </ul>
    </nav>

    <!-- ================= REGISTER FORM ================= -->
    <div class="max-w-md mx-auto bg-white shadow p-8 mt-12 rounded">

        <h2 class="text-2xl font-bold mb-4 text-center">Đăng ký tài khoản</h2>

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="text-red-600 mb-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-medium">Họ và tên</label>
                <input type="text" name="name"
                       class="w-full border border-gray-300 px-4 py-2 rounded focus:ring focus:ring-blue-200"
                       required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email"
                       class="w-full border border-gray-300 px-4 py-2 rounded focus:ring focus:ring-blue-200"
                       required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Mật khẩu</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 px-4 py-2 rounded focus:ring focus:ring-blue-200"
                       required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Nhập lại mật khẩu</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-gray-300 px-4 py-2 rounded focus:ring focus:ring-blue-200"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">
                Đăng ký
            </button>

            <p class="text-center mt-2 text-gray-700">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Đăng nhập</a>
            </p>
        </form>

    </div>

</body>

</html>
