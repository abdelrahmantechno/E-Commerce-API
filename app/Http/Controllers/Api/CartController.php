<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sessionId = $request->session()->getId();
        $cartItems = Cart::with('product')
            ->where(function ($q) use ($sessionId) {
                if (Auth::check()) {
                    $q->where('user_id', Auth::id())->orWhere('session_id', $sessionId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })->get();

        return response()->json([
            'status' => 'success',
            'data' => $cartItems
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);

        if ($request->quantity > $product->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Quantity exceeds stock'
            ], 400);
        }

        $userId = Auth::id();
        $sessionId = $request->session()->getId();
        $quantity = $request->quantity;
        $price = $product->price;
        $total = $price * $quantity;

        $cartItem = Cart::where(function ($q) use ($userId, $sessionId, $product) {
            if (Auth::check()) {
                $q->where('user_id', $userId)->where('product_id', $product->id);
            } else {
                $q->where('session_id', $sessionId)->where('product_id', $product->id);
            }
        })->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->total = $cartItem->price * $cartItem->quantity;
            $cartItem->save();
        } else {
            $cartItem = Cart::create([
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
                'product_id' => $product->id,
                'price' => $price,
                'quantity' => $quantity,
                'total' => $total
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to cart',
            'data' => $cartItem
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('id', $cart->id)
            ->where(function ($q) {
                if (Auth::check()) {
                    $q->where('user_id', Auth::id());
                }
            })->first();

        if (!$cartItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cart item not found'
            ], 404);
        }

        $product = Product::find($cartItem->product_id);

        if ($request->quantity > $product->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Quantity exceeds stock'
            ], 400);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->total = $cartItem->price * $cartItem->quantity;
        $cartItem->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Cart item updated',
            'data' => $cartItem
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cartItem)
    {
        if (!$cartItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cart item not found'
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cart item removed'
        ]);
    }

    public function clear(Request $request)
    {
        $sessionId = $request->session()->getId();
        $query = Cart::query();
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', $sessionId);
        }
        $query->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cart cleared'
        ]);
    }

    public function checkout(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'You must be logged in to checkout'
            ], 401);
        }

        $cartItems = Cart::where('user_id', $userId)->get();
        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cart is empty'
            ], 400);
        }

        $subtotal = $cartItems->sum('total');
        $discount = 0;

        if ($request->coupon_code) {
            $coupon = \App\Models\Coupon::where('code', $request->coupon_code)
                ->where(function ($q) {
                    $q->where('expires_at', '>=', now())
                        ->orWhereNull('expires_at');
                })->first();

            if ($coupon) {
                $discount = $coupon->discount;
            }
        }

        $total = max($subtotal - $discount, 0);

        $order = Order::create([
            'user_id' => $userId,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach ($cartItems as $item) {
            OrderDetails::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'total' => $item->total
            ]);

            $product = Product::find($item->product_id);
            $product->quantity -= $item->quantity;
            $product->save();
        }

        Cart::where('user_id', $userId)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Order created successfully',
            'data' => $order
        ]);
    }
}
