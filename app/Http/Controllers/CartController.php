<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // HIỂN THỊ GIỎ HÀNG
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
                    ->with('book')
                    ->get();

        $cartQuantity = $cart->sum('quantity');

        return view('cart.index', compact('cart', 'cartQuantity'));
    }

    // THÊM VÀO GIỎ HÀNG
    public function add(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ.');
        }

        $book = Book::find($request->book_id);
        if (!$book) {
            return back()->with('error', 'Sản phẩm không tồn tại.');
        }


        $price = $book->price;


        $cartItem = Cart::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();

        $quantityToAdd = $request->quantity ?? 1;

        if ($cartItem) {

    // Kiểm tra tồn kho theo BOOK
    if ($cartItem->quantity + $quantityToAdd > $book->quantity) {
        return back()->with('error', 'Không thể thêm quá số lượng tồn kho.');
    }

    $cartItem->quantity += $quantityToAdd;
    $cartItem->price = $price;
    $cartItem->save();

} else {

    // Kiểm tra tồn kho theo BOOK
    if ($quantityToAdd > $book->quantity) {
        return back()->with('error', 'Không thể thêm quá số lượng tồn kho.');
    }

    Cart::create([
        'user_id'  => auth()->id(),
        'book_id'  => $book->id,
        'price'    => $price,
        'quantity' => $quantityToAdd,
    ]);
}


        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function update(Request $request, $id)
{
    // Lấy item trong DB
    $cartItem = Cart::where('user_id', auth()->id())
                    ->where('id', $id)
                    ->with('book')
                    ->first();

    if (!$cartItem) {
        return back()->with('error', 'Không tìm thấy sản phẩm trong giỏ hàng.');
    }

    $book = $cartItem->book;
    if (!$book) {
        return back()->with('error', 'Sách không tồn tại.');
    }

    // TĂNG SỐ LƯỢNG
    if ($request->action == 'plus') {
        if ($cartItem->quantity < $book->quantity) {
            $cartItem->quantity++;
        } else {
            return back()->with('error', 'Không thể tăng vì vượt quá số lượng trong kho.');
        }
    }

    // GIẢM SỐ LƯỢNG
    if ($request->action == 'minus') {
        if ($cartItem->quantity > 1) {
            $cartItem->quantity--;
        }
    }

    // LƯU VÀO DATABASE
    $cartItem->save();

    return back();
}




    // XÓA KHỎI GIỎ HÀNG
    public function remove($id)
    {
        Cart::where('user_id', auth()->id())
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ!');
    }

    // HIỂN THỊ TRANG THANH TOÁN (nếu bạn cần)
    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())
                    ->with('book')
                    ->get();

        if ($cart->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $total = $cart->sum(function ($item) {
            return ($item->price ?? $item->book->price) * $item->quantity;
        });

        $cartQuantity = $cart->sum('quantity');

        return view('checkout', compact('cart', 'total', 'cartQuantity'));
    }

    // XỬ LÝ THANH TOÁN: tạo Order, lưu OrderItem, trừ tồn kho, lưu session cho confirm
    public function processCheckout(Request $request)
{
    $request->validate([
        'name'            => 'required',
        'email'           => 'required|email',
        'phone'           => 'required',
        'address'         => 'required',
        'payment_method'  => 'required',
        'shipping_fee'    => 'required|integer'   // 👈 Thêm validate phí ship
    ]);

    $cart = Cart::where('user_id', auth()->id())->with('book')->get();
    if ($cart->count() == 0) {
        return back()->with('error', 'Giỏ hàng trống.');
    }

    // Kiểm tra tồn kho
    foreach ($cart as $item) {
        $available = $item->book->quantity ?? 0;
        if ($item->quantity > $available) {
            return back()->with('error', 'Số lượng sản phẩm "' . $item->book->title . '" vượt quá tồn kho.');
        }
    }

    // Tổng tiền sản phẩm
    $totalProduct = $cart->sum(function ($i) {
    return ($i->price ?? $i->book->price) * $i->quantity;
});

    // Lấy phí ship do người dùng chọn
$shipping = (int) $request->shipping_fee;



// Tổng thanh toán cuối cùng
$grandTotal = $totalProduct + $shipping;

// Tạo đơn hàng
$order = Order::create([
    'user_id'        => auth()->id(),
    'order_code'     => 'DH' . time(),
    'name'           => $request->name,
    'email'          => $request->email,
    'phone'          => $request->phone,
    'address'        => $request->address,
    'shipping_fee' => $shipping,
    'total' => $grandTotal,

    'payment_method' => $request->payment_method,
    'status'         => 'pending'
]);


    // Lưu từng sản phẩm trong giỏ
    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'book_id'  => $item->book->id,
            'quantity' => $item->quantity,
            'price'    => $item->price ?? $item->book->price,
        ]);

        // Trừ tồn kho
        $item->book->quantity -= $item->quantity;
        $item->book->save();
    }

    // Xóa giỏ hàng
    Cart::where('user_id', auth()->id())->delete();

    // Nếu thanh toán chuyển khoản → redirect sang trang confirm
    if ($request->payment_method === 'bank') {

        $bank = "MB Bank";
        $account = "0329260243";
        $account_name = "Trịnh Minh Đô";
        $qr = asset('storage/books/anh.png');

        session()->put('checkout_data', [
            'order_id'    => $order->id,
            'order_code'  => $order->order_code,
            'total'       => $grandTotal,     // 👈 Dùng tổng cuối
            'payment_method' => 'bank',

            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,

            'bank'         => $bank,
            'account'      => $account,
            'account_name' => $account_name,
            'qr'           => $qr,
        ]);

        return redirect()->route('checkout.confirm');
    }

    // COD → hoàn tất ngay
    $order->status = 'completed';
    $order->save();

    return view('checkout.success', [
        'order_code'    => $order->order_code,
        'total'         => $grandTotal,
        'payment_method'=> 'cod',
        'name'          => $request->name,
        'email'         => $request->email,
        'phone'         => $request->phone,
        'address'       => $request->address,

        'cartQuantity'  => 0,
        'categories'    => \App\Models\Category::all()
    ]);
}


    
}
