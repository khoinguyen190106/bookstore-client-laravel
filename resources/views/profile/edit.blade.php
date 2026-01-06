<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thông tin tài khoản</title>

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
                <input type="text" name="keyword"
                    placeholder="Tìm kiếm sản phẩm..."
                    class="w-full border border-gray-300 px-4 py-2 rounded-l-lg focus:ring focus:ring-blue-200">
                <button
                    class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700">Tìm</button>
            </form>

            <!-- User + Cart -->
            <div class="flex items-center space-x-6">

                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fa fa-user"></i> Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fa fa-user-plus"></i> Đăng ký
                    </a>
                @endguest



                @auth
                    <!-- USER DROPDOWN -->
                    <div class="relative" x-data="{ open: false }">

                        <button @click="open = !open"
                            class="flex items-center gap-2 text-gray-700 hover:text-blue-600">
                            <i class="fa fa-user"></i>
                            {{ auth()->user()->name }}
                            <i class="fa fa-caret-down"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 bg-white w-56 rounded shadow-lg p-2 z-50">

                            <p class="px-3 py-2 text-sm text-gray-600 border-b">
                                {{ auth()->user()->email }}
                            </p>

                            <a href="{{ route('orders.history') }}"
                               class="block px-3 py-2 text-sm hover:bg-gray-100">
                                <i class="fa fa-receipt"></i> Lịch sử đơn hàng
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="block px-3 py-2 text-sm hover:bg-gray-100">
                                Thông tin tài khoản
                            </a>

                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="block px-3 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fa fa-sign-out-alt"></i> Đăng xuất
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                  class="hidden">@csrf</form>

                        </div>
                    </div>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}"
                   class="relative text-gray-700 hover:text-blue-600">
                    <i class="fa fa-shopping-cart text-2xl"></i>
                    @if ($cartQuantity > 0)
                        <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-2 rounded-full">
                            {{ $cartQuantity }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <!-- ================= MENU ================= -->
    <nav class="bg-gray-800 relative z-40">
        <ul class="flex justify-center space-x-10 text-white py-3 text-lg">

            <li><a href="/" class="hover:text-yellow-300">Trang chủ</a></li>

            <li class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="hover:text-yellow-300 flex items-center gap-1">
                    Sách <i class="fa fa-caret-down text-xs"></i>
                </button>

                <ul x-show="open" @click.away="open = false" x-transition.origin.top
                    class="absolute left-0 bg-white text-gray-700 w-48 rounded shadow-lg top-full mt-2 z-50">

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

    <!-- ================= PROFILE CONTENT ================= -->
    <div class="max-w-5xl mx-auto mt-10 mb-20 px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-8">Thông tin tài khoản</h1>

        <div class="space-y-10">

            <!-- ================= PROFILE INFO ================= -->
            <div class="bg-white shadow p-6 rounded-lg">

                <h2 class="text-xl font-bold mb-2">Cập nhật thông tin</h2>
                <p class="text-gray-600 mb-4">Bạn có thể thay đổi tên, email, địa chỉ và số điện thoại.</p>

                <form method="POST" action="{{ route('profile.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    @method('patch')

                    <div>
                        <label class="font-semibold">Họ tên</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div class="md:col-span-2">
                        <label class="font-semibold">Địa chỉ</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div class="md:col-span-2 mt-4">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold">
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>

            <!-- ================= PASSWORD UPDATE ================= -->
            <div class="bg-white shadow p-6 rounded-lg">

                <h2 class="text-xl font-bold mb-2">Đổi mật khẩu</h2>
                <p class="text-gray-600 mb-4">Đặt mật khẩu mới mạnh và an toàn hơn.</p>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label class="font-semibold">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Mật khẩu mới</label>
                        <input type="password" name="password"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Nhập lại mật khẩu mới</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border px-3 py-2 rounded mt-1">
                    </div>

                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold">
                        Lưu mật khẩu
                    </button>
                </form>

            </div>

        </div>

    </div>

</body>

</html>
