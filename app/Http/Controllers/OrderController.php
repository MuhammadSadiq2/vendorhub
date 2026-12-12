<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Events\OrderPlaced;
use App\Jobs\SendOrderConfirmationEmail;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Order::class);
        $query = Order::query();

        if (Auth::user()->hasRole('admin')) {
            $query->with('user:id,name');
        } else {
            $query->where('user_id', Auth::id());
        }

        $orders = $query
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        Gate::authorize('create', Order::class);
        $cart = $request->session()->get('cart', []);
        if(empty($cart)){
            return redirect()->route('orders.index')->with('error', 'Cart is empty');
        }
        foreach ($cart as $productId => $quantity) {
        if (!is_int($quantity) || $quantity < 1) {
            return redirect()->back()->with('error', 'quantity must be 1 or more');
        }
    }
        
        $order = DB::transaction(function () use ($cart) {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'status' => 'pending',
                    'total' => 0,
                ]);
                
                foreach ($cart as $productId => $quantity) {
                    $product = Product::where('id', $productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if(!$product->isAvailable()){
                    abort(422, 'Product is not available');
                }elseif($product->stock < $quantity){
                    abort(422, 'Not enough stock');
                }
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'product_name' => $product->name,
                ]);
                $product->update([
                    'stock' => $product->stock - $quantity,
                ]);
            }   
            $order->update([
                'total' => $order->getOrderTotal(),
            ]);

            return $order;
        });

        OrderPlaced::dispatch($order);

        $request->session()->forget('cart');

        return redirect()->route('orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        $order->load('items');

        if (Auth::user()->hasRole('admin')) {
            $order->load('user:id,name');
        }

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::where('id', $order->id)
            ->lockForUpdate()
            ->firstOrFail();
            Gate::authorize('cancel', $lockedOrder);

            foreach ($lockedOrder->items as $item) {
                $product = Product::where('id', $item->product_id)
                ->lockForUpdate()
                ->first();
                 if(!$product){
                    continue;
                 }
                $product->update([
                    'stock' => $product->stock + $item->quantity,
                ]);
            }
            $lockedOrder->update([
                'status' => 'cancelled',
            ]);
        });
        return redirect()->route('orders.index');
    }

    public function updateStatus(Order $order,Request $request)
    {
        DB::transaction(function () use ($order, $request) {
        $order = Order::where('id', $order->id)
        ->lockForUpdate()
        ->firstOrFail();

        $validate = $request->validate([
            'newStatus' => 'required|in:confirmed,delivered',
        ]);
        $newStatus = $validate['newStatus'];
        Gate::authorize('updateStatus', [$order, $newStatus]);   
        $order->update([
            'status' => $newStatus
        ]);
        });
        return redirect()->route('orders.index');
    }


    public function resendConfirmationMail(Order $order)
    {
        Gate::authorize('resendConfirmationMail', $order);
        SendOrderConfirmationEmail::dispatch($order, true);
        return response()->json([
            'message' => 'Confirmation email resend request accepted.',
        ],202);
    }

}
