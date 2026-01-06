<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng - BookShop</title>

    <!-- Tailwind CSS -->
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
                <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..."
                       class="w-full border border-gray-300 px-4 py-2 rounded-l-lg focus:ring focus:ring-blue-200">
                <button class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700">Tìm</button>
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
                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 text-gray-700 hover:text-blue-600">
                            <i class="fa fa-user"></i> {{ auth()->user()->name }}
                            <i class="fa fa-caret-down"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 bg-white w-56 rounded shadow-lg p-2 z-50">

                            <p class="px-3 py-2 text-sm text-gray-600 border-b">{{ auth()->user()->email }}</p>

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

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        </div>
                    </div>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600">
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
                    class="absolute bg-white text-gray-700 w-48 rounded shadow-lg top-full mt-2 z-50">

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

    <!-- ================= ORDER HISTORY ================= -->
    <div class="max-w-6xl mx-auto bg-white shadow p-8 mt-10 mb-16 rounded">

        <h2 class="text-3xl font-bold text-gray-800 mb-6">Lịch sử đơn hàng</h2>

        @if ($orders->isEmpty())

            <p class="text-center text-gray-600 text-lg">
                Bạn chưa có đơn hàng nào.
            </p>

        @else

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="p-3 text-left">Mã đơn</th>
                            <th class="p-3 text-left">Tổng tiền</th>
                            <th class="p-3 text-left">Phương thức</th>
                            <th class="p-3 text-left">Trạng thái</th>
                            <th class="p-3 text-left">Ngày đặt</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold text-gray-800">#{{ $order->id }}</td>

                                <td class="p-3 text-red-600 font-bold">
                                    {{ number_format($order->total) }} đ
                                </td>

                                <td class="p-3 uppercase">{{ $order->payment_method }}</td>

                                <td class="p-3">
                                    <span class="
                                        px-3 py-1 rounded text-white text-sm
                                        @if($order->status == 'completed') bg-green-600
                                        @elseif($order->status == 'processing') bg-blue-600
                                        @elseif($order->status == 'cancelled') bg-red-600
                                        @else bg-gray-500
                                        @endif
                                    ">
                                        {{ $order->status }}
                                    </span>
                                </td>

                                <td class="p-3">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

</body>

</html>
