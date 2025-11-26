<?php

namespace App\Http\Controllers\Api;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wishlistItems = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $wishlistItems
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        $wishlistItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product already in wishlist'
            ], 400);
        }

        $wishlistItem = Wishlist::create([
            'user_id' => $userId,
            'product_id' => $productId
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to wishlist',
            'data' => $wishlistItem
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $wishlistItem = Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found in wishlist'
            ], 404);
        }

        $wishlistItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Product removed from wishlist'
        ]);
    }

    public function moveToCart($id)
    {
        $wishlistItem = Wishlist::with('product')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found in wishlist'
            ], 404);
        }

        $cartItem = \App\Models\Cart::where('user_id', Auth::id())
            ->where('product_id', $wishlistItem->product_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->total = $cartItem->price * $cartItem->quantity;
            $cartItem->save();
        } else {
            \App\Models\Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $wishlistItem->product_id,
                'price' => $wishlistItem->product->price,
                'quantity' => 1,
                'total' => $wishlistItem->product->price
            ]);
        }

        $wishlistItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Product moved to cart'
        ]);
    }
}
