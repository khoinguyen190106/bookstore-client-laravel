<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }}</title>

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
                    class="w-full border border-gray-300 px-4 py-2 rounded-l-lg focus:ring focus:ring-blue-200">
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

                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                @csrf
                            </form>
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

                <button @click="open = !open" class="hover:text-yellow-300 flex items-center gap-1">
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

    <!-- ================= PRODUCT DETAIL ================= -->
    <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- IMAGE -->
        <div class="w-full flex justify-center">
            <img src="{{ filter_var($book->cover_image, FILTER_VALIDATE_URL) ? $book->cover_image : asset('storage/' . $book->cover_image) }}"
                class="w-full max-w-sm rounded shadow-md object-contain bg-white p-4">
        </div>

        <!-- INFO -->
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-3 leading-tight">{{ $book->title }}</h1>

            <div class="text-3xl font-bold text-red-600 mb-6">
                {{ number_format($book->price) }} đ
            </div>

            <ul class="space-y-2 text-gray-700 text-lg mb-6">
                <li><b>Nhà xuất bản:</b> {{ $book->publisher->name ?? 'Đang cập nhật' }}</li>
                <li><b>Tác giả:</b> {{ $book->author->name ?? 'Đang cập nhật' }}</li>
                <li><b>Đối tượng:</b> {{ $book->target_audience ?? 'Đang cập nhật' }}</li>
                <li><b>Kích thước:</b> {{ $book->size ?? 'Đang cập nhật' }}</li>
                <li><b>Số trang:</b> {{ $book->pages ? $book->pages . ' trang' : 'Đang cập nhật' }}</li>
                <li><b>Định dạng:</b> {{ $book->format ?? 'Đang cập nhật' }}</li>
                </ul>

            

            <!-- ADD TO CART -->
            <form method="POST" action="{{ route('cart.add') }}" class="flex items-center space-x-4">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="price" id="price" value="{{ $book->price }}">
                <input type="number" name="quantity" class="border px-4 py-2 rounded w-24 text-lg" min="1"
                    value="1">

                @if ($book->quantity <= 0)
                    <p class="text-red-600 font-semibold text-lg">Hết hàng</p>
                @else
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 text-lg rounded-lg font-bold shadow">
                        Thêm vào giỏ
                    </button>
                @endif
            </form>

        </div>
    </div>

    <!-- ================= DESCRIPTION ================= -->
    <div class="max-w-7xl mx-auto px-6 bg-white shadow rounded p-6 mb-10">

        <h2 class="text-3xl font-bold mb-4">Mô tả sản phẩm</h2>
        <p class="text-gray-700 leading-relaxed text-lg">{{ $book->description }}</p>
    </div>

    <!-- ================= RELATED BOOKS (GIỐNG HOME) ================= -->
    <div class="max-w-7xl mx-auto px-6 mb-14">
        <h2 class="text-3xl font-bold mb-6">Sách liên quan</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach ($relatedBooks as $item)
                @php
                    $img = filter_var($item->cover_image, FILTER_VALIDATE_URL)
                        ? $item->cover_image
                        : asset('storage/' . $item->cover_image);
                @endphp

                <div class="bg-white shadow rounded p-4 hover:shadow-lg transition flex flex-col">

                    <div class="w-full h-64 bg-gray-100 rounded flex items-center justify-center overflow-hidden mb-3">
                        <img src="{{ $img }}" class="max-h-full object-contain">
                    </div>

                    <p class="font-semibold text-lg min-h-[48px] line-clamp-2">{{ $item->title }}</p>
                    <p class="text-red-600 font-bold mt-2">{{ number_format($item->price) }} đ</p>

                    <a href="{{ route('book.detail', $item->slug) }}"
                        class="mt-auto bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700">
                        Xem chi tiết
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    

</body>

</html>
