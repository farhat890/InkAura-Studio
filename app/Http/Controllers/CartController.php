<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.artwork.artist.user')
            ->firstOrCreate(['user_id' => auth()->id()]);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'artwork_id' => 'required|integer|exists:artworks,id',
            'quantity' => 'nullable|integer|min:1|max:50',
        ]);

        $artwork = Artwork::where('status', '!=', 'rejected')->findOrFail($validated['artwork_id']);
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $qty = (int) ($validated['quantity'] ?? 1);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('artwork_id', $artwork->id)
            ->first();

        if ($item) {
            if ($qty > 1) {
                $item->update(['quantity' => $qty]);
            } else {
                $item->update(['quantity' => 1]);
            }
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'artwork_id' => $artwork->id,
                'quantity' => $qty,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Added to cart!']);
        }

        return redirect()->route('cart.index')->with('success', 'Artwork added to cart!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:50',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);
        $item->update(['quantity' => (int) $validated['quantity']]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove($id)
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);
        $item->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
