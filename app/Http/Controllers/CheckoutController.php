<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Category;
use App\Models\Cart;

class CheckoutController extends Controller
{
    /**
     * HIỂN THỊ TRANG QR / XÁC NHẬN THANH TOÁN NGÂN HÀNG
     * Lấy dữ liệu từ session('checkout_data') do CartController tạo.
     */
    public function confirm()
    {
        $data = session('checkout_data');

        if (!$data) {
            return redirect('/')->with('error', 'Không tìm thấy thông tin thanh toán.');
        }

        // Lấy categories & cartQuantity để hiển thị header
        $categories = Category::all();
        $cartQuantity = auth()->check()
            ? Cart::where('user_id', auth()->id())->sum('quantity')
            : 0;

        return view('checkout.confirm', array_merge($data, [
            'order_code'   => $data['order_code'],
            'qr'           => $data['qr'],
            'categories'   => $categories,
            'cartQuantity' => $cartQuantity,
        ]));
    }

    /**
     * XỬ LÝ BUTTON “TÔI ĐÃ CHUYỂN KHOẢN”
     * Cập nhật Order trạng thái completed và chuyển sang success.blade.php
     */
    public function confirmPost()
    {
        $data = session('checkout_data');

        if (!$data) {
            return redirect('/')->with('error', 'Không tìm thấy thông tin đơn hàng.');
        }

        // Cập nhật trạng thái đơn hàng
        $order = Order::find($data['order_id']);
        if ($order) {
            $order->status = 'completed';
            $order->save();
        }

        // Xóa session sau khi hoàn tất
        session()->forget('checkout_data');

        // Chuẩn bị data trả về success.blade.php
        return view('checkout.success', [
            'order_code' => $data['order_code'],
            'total'      => $data['total'],
            'payment_method' => 'bank',
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'address'    => $data['address'],
            'categories' => Category::all(),
            'cartQuantity' => 0, // sau thanh toán thì giỏ hàng trống
        ]);
    }
}
