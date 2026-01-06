<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - BookShop</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

                <button class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700">
                    Tìm
                </button>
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
                    <!-- User dropdown -->
                    <div class="relative" x-data="{ open: false }">

                        <button @click="open = !open" class="flex items-center gap-2 text-gray-700 hover:text-blue-600">
                            <i class="fa fa-user"></i>
                            {{ auth()->user()->name }}
                            <i class="fa fa-caret-down"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 bg-white w-56 rounded shadow-lg p-2 z-50">

                            <p class="px-3 py-2 text-sm text-gray-600 border-b">
                                {{ auth()->user()->email }}
                            </p>

                            <a href="{{ route('orders.history') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">
                                <i class="fa fa-receipt"></i> Lịch sử đơn hàng
                            </a>

                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">
                                Thông tin tài khoản
                            </a>

                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="block px-3 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fa fa-sign-out-alt"></i> Đăng xuất
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>

                        </div>
                    </div>
                @endauth

                <!-- Cart icon -->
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
                <button @click="open = !open" class="hover:text-yellow-300 flex items-center gap-1">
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


    <!-- ================= CART CONTENT ================= -->
    <div class="max-w-6xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-6">Giỏ hàng của bạn</h1>

        @if (!$cart || count($cart) == 0)

            <p class="text-center text-gray-600 text-lg">Giỏ hàng của bạn đang trống.</p>

            <div class="text-center mt-6">
                <a href="/" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">
                    Quay lại trang chủ
                </a>
            </div>
        @else
            <!-- TABLE -->
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="w-full border-collapse text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">Sản phẩm</th>
                            <th class="p-4">Đơn giá</th>
                            <th class="p-4">Số lượng</th>
                            <th class="p-4">Thành tiền</th>
                            <th class="p-4"></th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $total = 0;
                            $hasOutOfStock = false;
                        @endphp

                        @foreach ($cart as $item)
                            @php
                                $book = $item->book;
                                $isOut = !$book || $book->quantity <= 0;

                                if ($isOut) {
                                    $hasOutOfStock = true;
                                }

                                $subtotal = $book ? $book->price * $item->quantity : 0;
                                $total += $subtotal;

                                $img = filter_var($book->cover_image, FILTER_VALIDATE_URL)
                                    ? $book->cover_image
                                    : asset('storage/' . $book->cover_image);
                            @endphp

                            <tr class="border-t {{ $isOut ? 'bg-red-50' : '' }}">

                                <!-- Product -->
                                <td class="p-4">
                                    <div class="flex items-center space-x-4">

                                        <img src="{{ $img }}" class="w-16 h-20 object-cover rounded shadow">

                                        <div>
                                            <p class="font-semibold">{{ $book->title }}</p>

                                            @if ($isOut)
                                                <span class="text-red-600 text-sm">
                                                    * Sản phẩm này đã hết hàng
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4 text-gray-700 font-medium">
                                    {{ number_format($book->price) }} đ
                                </td>

                                <td class="p-4">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                        class="flex items-center space-x-2">
                                        @csrf

                                        <button type="submit" name="action" value="minus"
                                            class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
                                            –
                                        </button>

                                        <span class="px-4 py-1 bg-white border rounded">
                                            {{ $item->quantity }}
                                        </span>

                                        <button type="submit" name="action" value="plus"
                                            class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
                                            +
                                        </button>
                                    </form>


                                </td>


                                <td class="p-4 font-semibold">
                                    {{ number_format($subtotal) }} đ
                                </td>

                                <td class="p-4">

                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        <button class="text-red-600 hover:text-red-800 font-semibold">
                                            Xóa
                                        </button>
                                    </form>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>


            <!-- SUMMARY -->
            <div class="mt-6 bg-white shadow p-6 rounded-lg">

                <p class="text-xl">
                    <strong>Tổng cộng:</strong>
                    <span class="text-red-600 font-bold">
                        {{ number_format($total) }} đ
                    </span>
                </p>

                @if ($hasOutOfStock)
                    <p class="text-red-600 font-semibold mt-2">
                        Không thể thanh toán vì có sản phẩm đã hết hàng.
                        Vui lòng xóa sản phẩm hết hàng khỏi giỏ.
                    </p>
                @else
                    <a href="{{ route('checkout') }}"
                        class="mt-4 inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Tiến hành thanh toán
                    </a>
                @endif
            </div>

        @endif

    </div>

</body>

</html>
