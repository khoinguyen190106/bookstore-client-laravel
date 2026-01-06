<header>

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
                            <i class="fa fa-user"></i> {{ auth()->user()->name }}
                            <i class="fa fa-caret-down"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 bg-white w-56 rounded shadow-lg p-3 z-50">

                            <p class="px-3 py-2 text-gray-600 border-b text-sm">
                                {{ auth()->user()->email }}
                            </p>

                            <a href="{{ route('orders.history') }}" class="block px-3 py-2 hover:bg-gray-100 text-sm">
                                <i class="fa fa-receipt"></i> Lịch sử đơn hàng
                            </a>

                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 hover:bg-gray-100 text-sm">
                                Thông tin tài khoản
                            </a>

                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="block px-3 py-2 text-red-600 hover:bg-gray-100 text-sm">
                                <i class="fa fa-sign-out-alt"></i> Đăng xuất
                            </a>

                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>

                        </div>

                    </div>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600">
                    <i class="fa fa-shopping-cart text-2xl"></i>
                    @if ($cartQuantity > 0)
                        <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">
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

                <ul x-show="open" @click.away="open = false"
                    class="absolute bg-white text-gray-700 w-48 rounded shadow-lg top-full mt-2 z-50">

                    @foreach ($categories as $cat)
                        <li>
                            <a href="{{ route('category.show', $cat->slug) }}"
                                class="block px-4 py-2 hover:bg-gray-100">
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
</header>
