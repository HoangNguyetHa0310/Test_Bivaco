<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders
     */
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show create order form
     */
    public function create()
    {
        $users = User::where('status', 'active')->get();
        return view('orders.create', compact('users'));
    }

    /**
     * Store new order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_code' => 'required|string|unique:orders',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        Order::create($validated);

        return redirect()->route('orders.index')->with('success', 'Tạo đơn hàng thành công!');
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load('user');
        return view('orders.show', compact('order'));
    }

    /**
     * Edit order
     */
    public function edit(Order $order)
    {
        $users = User::where('status', 'active')->get();
        return view('orders.edit', compact('order', 'users'));
    }

    /**
     * Update order
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_code' => 'required|string|unique:orders,order_code,' . $order->id,
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Cập nhật đơn hàng thành công!');
    }

    /**
     * Delete order
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Xóa đơn hàng thành công!');
    }
}
