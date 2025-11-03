<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Shop;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'shop', 'deliveryUser', 'address');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'shop', 'deliveryUser', 'address', 'orderItems.menuItem');
        return view('admin.order.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('user', 'shop', 'deliveryUser', 'address');
        $deliveryUsers = User::whereHas('role', function($q) {
            $q->where('name', 'delivery');
        })->get();
        return view('admin.order.edit', compact('order', 'deliveryUsers'));
    }

    public function update(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,accepted,preparing,ready,out_for_delivery,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'delivery_user_id' => 'nullable|exists:users,id',
            'cancellation_reason' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = $request->only(['status', 'payment_status', 'delivery_user_id', 'cancellation_reason']);
        
        // Update timestamps based on status
        if ($request->status == 'accepted' && !$order->accepted_at) {
            $updateData['accepted_at'] = now();
        } elseif ($request->status == 'preparing' && !$order->preparing_at) {
            $updateData['preparing_at'] = now();
        } elseif ($request->status == 'ready' && !$order->ready_at) {
            $updateData['ready_at'] = now();
        } elseif ($request->status == 'out_for_delivery' && !$order->out_for_delivery_at) {
            $updateData['out_for_delivery_at'] = now();
        } elseif ($request->status == 'delivered' && !$order->delivered_at) {
            $updateData['delivered_at'] = now();
        } elseif ($request->status == 'cancelled' && !$order->cancelled_at) {
            $updateData['cancelled_at'] = now();
        }

        $order->update($updateData);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order updated successfully!');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
