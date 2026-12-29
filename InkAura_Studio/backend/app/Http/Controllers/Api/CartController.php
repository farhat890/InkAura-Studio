<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    private function getCartKey(Request $request): string
    {
        $user = $request->user();
        return "cart:{$user->_id}";
    }

    public function index(Request $request)
    {
        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => [], 'subtotal' => 0];

        return response()->json($cart);
    }

    public function addItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'artwork_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'customization' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => []];

        // Check if item exists
        $existingIndex = null;
        foreach ($cart['items'] as $index => $item) {
            if ($item['artwork_id'] === $request->artwork_id) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            $cart['items'][$existingIndex]['quantity'] += $request->quantity;
        } else {
            $cart['items'][] = [
                'artwork_id' => $request->artwork_id,
                'quantity' => $request->quantity,
                'customization' => $request->customization,
                'added_at' => now()->toISOString(),
            ];
        }

        Redis::set($key, json_encode($cart), 'EX', 604800); // 7 days

        return response()->json($cart);
    }

    public function updateItem(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => []];

        foreach ($cart['items'] as $index => $item) {
            if ($item['artwork_id'] === $id) {
                $cart['items'][$index]['quantity'] = $request->quantity;
                break;
            }
        }

        Redis::set($key, json_encode($cart), 'EX', 604800);

        return response()->json($cart);
    }

    public function removeItem(Request $request, $id)
    {
        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => []];

        $cart['items'] = array_values(array_filter(
            $cart['items'],
            fn($item) => $item['artwork_id'] !== $id
        ));

        Redis::set($key, json_encode($cart), 'EX', 604800);

        return response()->json($cart);
    }

    public function clear(Request $request)
    {
        $key = $this->getCartKey($request);
        Redis::del($key);

        return response()->json(['message' => 'Cart cleared']);
    }

    public function calculate(Request $request)
    {
        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => []];

        $subtotal = 0;
        $items = [];

        foreach ($cart['items'] as $item) {
            $artwork = \App\Models\Artwork::where('uuid', $item['artwork_id'])->first();
            if ($artwork) {
                $itemTotal = $artwork->price * $item['quantity'];
                $subtotal += $itemTotal;
                $items[] = [
                    'artwork_id' => $item['artwork_id'],
                    'artwork' => $artwork,
                    'quantity' => $item['quantity'],
                    'unit_price' => $artwork->price,
                    'total_price' => $itemTotal,
                    'customization' => $item['customization'],
                ];
            }
        }

        $platformFee = round($subtotal * 0.15, 2);
        $tax = round($subtotal * 0.05, 2);
        $shipping = 0; // Calculate based on address later
        $total = $subtotal + $platformFee + $tax + $shipping;

        return response()->json([
            'items' => $items,
            'subtotal' => $subtotal,
            'platform_fee' => $platformFee,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'currency' => 'PKR',
        ]);
    }

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipping_address' => 'required|array',
            'payment_method' => 'required|in:stripe,razorpay,bank_transfer,cod',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $key = $this->getCartKey($request);
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : ['items' => []];

        if (empty($cart['items'])) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        // Calculate totals
        $subtotal = 0;
        $orderItems = [];

        foreach ($cart['items'] as $item) {
            $artwork = \App\Models\Artwork::where('uuid', $item['artwork_id'])->first();
            if ($artwork) {
                $itemTotal = $artwork->price * $item['quantity'];
                $subtotal += $itemTotal;

                $orderItems[] = [
                    'artwork_id' => $artwork->_id,
                    'artwork_snapshot' => [
                        'title' => $artwork->title,
                        'images' => $artwork->images,
                        'pricing' => $artwork->pricing,
                        'physical_specs' => $artwork->physical_specs,
                    ],
                    'artist_id' => $artwork->artist_id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $artwork->price,
                    'total_price' => $itemTotal,
                    'customization' => $item['customization'] ?? null,
                ];
            }
        }

        $platformFee = round($subtotal * 0.15, 2);
        $tax = round($subtotal * 0.05, 2);
        $shipping = 0;
        $total = $subtotal + $platformFee + $tax + $shipping;

        // Create order
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'uuid' => \Illuminate\Support\Str::uuid(),
            'customer_id' => $user->_id,
            'customer_snapshot' => [
                'name' => $user->display_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'shipping_address' => $request->shipping_address,
            ],
            'items' => $orderItems,
            'pricing' => [
                'subtotal' => $subtotal,
                'platform_fee' => $platformFee,
                'shipping_fee' => $shipping,
                'tax' => $tax,
                'discount' => 0,
                'total' => $total,
                'currency' => 'PKR',
            ],
            'shipping' => [
                'status' => 'pending',
                'address' => $request->shipping_address,
            ],
            'payment' => [
                'method' => $request->payment_method,
                'status' => 'pending',
            ],
            'status' => 'pending',
        ]);

        // Clear cart
        Redis::del($key);

        return response()->json([
            'order' => $order,
            'message' => 'Order created successfully',
        ], 201);
    }

    public function webhook(Request $request)
    {
        // TODO: Implement Stripe/Razorpay webhook handling
        return response()->json(['status' => 'received']);
    }
}