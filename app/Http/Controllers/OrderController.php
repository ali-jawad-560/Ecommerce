<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Route;

class OrderController extends Controller
{
    public function sales()
    {
        Gate::authorize('isSeller');

        $sellerId = auth()->id();
        $sales = Order::whereHas('order_items', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })->with('user')->latest()->paginate(5);

        return view('seller-orders', compact('sales'));
    }

    public function soldItems($orderId)
    {
        Gate::authorize('isSeller');

        $sellerId = auth()->id();

        $sale = Order::where('id', $orderId)
            ->whereHas('order_items', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->firstOrFail();

        $sold_items = OrderItem::where('order_id', $sale->id)
            ->where('seller_id', $sellerId)
            ->with(['product', 'order.user'])
            ->get();

        return view('seller-order', compact('sold_items', 'sale'));
    }

// public function soldItemsAdmin(Request $request)
//     {
//         Gate::authorize('isAdmin');

//         $req = Request::create('/api/sales?page=' . $request->get('page', 1), 'GET');
//     $res = Route::dispatch($req);
//     $sales_api = json_decode($res->getContent(), true);

//     $sales = new LengthAwarePaginator(
//         $sales_api['data'] ?? [],
//         $sales_api['total'] ?? 0,
//         $sales_api['per_page'] ?? 5,
//         $sales_api['current_page'] ?? 1,
//         [
//             'path' => $request->url(),
//             'query' => $request->query()
//         ]
//     );

//         return view('/dashboard-sales', compact('sales'));
//     }

    public function orders()
    {
        Gate::authorize('isBuyer');

        $orders = Order::where('buyer_id', auth()->id())->latest()->paginate(5);

        return view("/orders", compact("orders"));
    }


    public function order_items($orderId)
    {
        Gate::authorize('isBuyer');

        $order = Order::where('id', $orderId)
            ->where('buyer_id', auth()->id())
            ->firstOrFail();

        $order_items = OrderItem::where('order_id', $order->id)
            ->with('product')
            ->get();

        return view('order', compact('order_items', 'order'));
    }
}
