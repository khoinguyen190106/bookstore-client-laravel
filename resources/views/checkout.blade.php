<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán - BookShop</title>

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
                <input type="text" name="keyword" placeholder="Tìm kiếm sách..."
                    class="w-full border border-gray-300 px-4 py-2 rounded-l-lg focus:ring focus:ring-blue-200"
                    required>
                <button class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700">Tìm</button>
            </form>

            <!-- User & Cart -->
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

                            <form id="logout-form" action="{{ route('logout') }}" class="hidden" method="POST">
                                @csrf
                            </form>
                        </div>
                    </div>
                @endauth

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
                    Sách
                    <i class="fa fa-caret-down text-xs"></i>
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

    <!-- ================= CHECKOUT CONTENT ================= -->
    <div class="max-w-7xl mx-auto px-6 py-12">

        <h1 class="text-3xl font-bold mb-6">Sản phẩm trong giỏ hàng</h1>

        <!-- TABLE -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Ảnh</th>
                        <th class="p-3 text-left">Tên sản phẩm</th>
                        <th class="p-3 text-center">SL</th>
                        <th class="p-3 text-right">Giá</th>
                        <th class="p-3 text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($cart as $item)
                        @php
                            $img = filter_var($item->book->cover_image, FILTER_VALIDATE_URL)
                                ? $item->book->cover_image
                                : asset('storage/' . $item->book->cover_image);
                        @endphp

                        <tr class="border-b">
                            <td class="p-3">
                                <img src="{{ $img }}" class="w-20 h-24 object-cover rounded shadow">
                            </td>
                            <td class="p-3 font-semibold">{{ $item->book->title }}</td>
                            <td class="p-3 text-center">{{ $item->quantity }}</td>
                            <td class="p-3 text-right text-blue-600 font-semibold">
                                {{ number_format($item->price ?? $item->book->price) }} đ
                            </td>
                            <td class="p-3 text-right text-red-600 font-bold">
                                {{ number_format(($item->price ?? $item->book->price) * $item->quantity) }} đ
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <h2 class="text-2xl font-bold mt-6">
            Tổng tiền:
            <span class="text-red-600">{{ number_format($total) }} đ</span>
        </h2>

        <!-- ================= FORM ================= -->
        <div class="bg-white shadow rounded p-6 mt-10">
            <h2 class="text-2xl font-bold mb-4">Thông tin thanh toán</h2>

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="font-semibold">Họ tên</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}"
                        class="w-full border px-4 py-2 rounded" required>
                </div>

                <div>
                    <label class="font-semibold">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}"
                        class="w-full border px-4 py-2 rounded" required>
                </div>

                <div>
                    <label class="font-semibold">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ auth()->user()->phone }}"
                        class="w-full border px-4 py-2 rounded" required>
                </div>

                <div>
                    <label class="font-semibold">Địa chỉ giao hàng</label>
                    <input type="text" name="address" value="{{ auth()->user()->address }}"
                        class="w-full border px-4 py-2 rounded" required>
                </div>

                <div>
                    <label class="font-semibold">Phương thức thanh toán</label>
                    <select name="payment_method" class="w-full border px-4 py-2 rounded">
                        <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                        <option value="bank">Chuyển khoản ngân hàng</option>
                    </select>
                </div>

                <!-- SHIPPING OPTIONS -->
                <div class="mt-6 bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-semibold mb-3">Phí vận chuyển</h2>

                    <select name="shipping_fee" id="shipping_fee" class="border px-3 py-2 rounded">
                        <option value="30000">Giao thường (3–5 ngày) +30.000 đ</option>
                        <option value="60000">Hỏa tốc (2 giờ) +60.000 đ</option>
                    </select>


                    <p class="mt-4 text-lg">
                        <strong>Tổng thanh toán:</strong>
                        <span id="grandTotal" class="text-red-600 font-bold">
                            {{ number_format($total) }} đ
                        </span>
                    </p>

                </div>

                <script>
                    const shippingSelect = document.getElementById('shipping_fee');
                    const totalText = document.getElementById('grandTotal');
                    const baseTotal = {{ $total }}; 

                    function updateTotal() {
                        const ship = parseInt(shippingSelect.value) || 0;
                        const sum = baseTotal + ship;
                        totalText.innerText = sum.toLocaleString('vi-VN') + ' đ';
                    }

                    
                    shippingSelect.addEventListener('change', updateTotal);

                    
                    updateTotal();
                </script>




                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg text-lg font-bold">
                    Xác nhận thanh toán
                </button>

            </form>
        </div>

    </div>

</body>

</html>
