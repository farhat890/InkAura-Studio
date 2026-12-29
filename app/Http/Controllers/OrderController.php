<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Support\SchemaRepair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function place(Request $request)
    {
        $rules = [
            'shipping_address' => 'required|string|max:1000',
            'city' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:online,cod',
            'payment_provider' => 'required_if:payment_method,online|nullable|in:sadapay,jazzcash,easypaisa,card,bank',
            'cod_phone' => 'nullable|string|max:40',
        ];

        $provider = $request->input('payment_provider');
        if ($request->input('payment_method') === 'online') {
            if (in_array($provider, ['sadapay', 'jazzcash', 'easypaisa'], true)) {
                $rules['sender_name'] = 'required|string|max:255';
                $rules['sender_account'] = 'required|string|max:100';
                $rules['transaction_id'] = 'required|string|max:150';
            } elseif ($provider === 'bank') {
                $rules['sender_bank'] = 'required|string|max:120';
                $rules['sender_name'] = 'required|string|max:255';
                $rules['sender_account'] = 'required|string|max:120';
                $rules['transaction_id'] = 'required|string|max:150';
            } elseif ($provider === 'card') {
                $rules['card_holder'] = 'required|string|max:255';
                $rules['card_number'] = 'required|string|min:12|max:25';
                $rules['card_expiry'] = 'required|string|max:10';
                $rules['card_cvv'] = 'required|string|min:3|max:4';
            }
        }

        $validated = $request->validate($rules);
        SchemaRepair::ensurePaymentColumns();

        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $totalAmount = $cart->total;
        $paymentMethod = $validated['payment_method'];
        $paymentProvider = $paymentMethod === 'cod' ? 'cod' : $validated['payment_provider'];

        $senderName = $validated['sender_name'] ?? $request->input('name', auth()->user()->name);
        $senderAccount = $validated['sender_account'] ?? $validated['cod_phone'] ?? $validated['phone'] ?? null;
        $transactionId = $validated['transaction_id'] ?? null;
        $paymentDetails = '';

        if ($paymentMethod === 'cod') {
            $contact = $validated['cod_phone'] ?? $validated['phone'] ?? 'N/A';
            $paymentDetails = "Cash on Delivery confirmed (Contact: {$contact}). Pay cash upon parcel delivery.";
        } elseif (in_array($paymentProvider, ['sadapay', 'jazzcash', 'easypaisa'], true)) {
            $label = match ($paymentProvider) {
                'sadapay' => 'SadaPay (03156246607 - Farhat Shabeer)',
                'jazzcash' => 'JazzCash (03156246607 - Farhat Shabeer)',
                default => 'EasyPaisa (03156246607 - Farhat Shabeer)',
            };
            $paymentDetails = "{$label} payment submitted by {$senderName} ({$senderAccount}), TID: {$transactionId}.";
        } elseif ($paymentProvider === 'bank') {
            $bankName = $validated['sender_bank'] ?? 'Bank';
            $paymentDetails = "Bank Transfer / RAAST (03156246607 Farhat Shabeer) via {$bankName} by {$senderName} (Acc/IBAN: {$senderAccount}), Ref: {$transactionId}.";
        } elseif ($paymentProvider === 'card') {
            $digits = preg_replace('/\D+/', '', (string) ($validated['card_number'] ?? ''));
            $last4 = strlen($digits) >= 4 ? substr($digits, -4) : '****';
            $senderName = $validated['card_holder'];
            $senderAccount = '**** **** **** ' . $last4;
            $transactionId = 'CARD-' . strtoupper(uniqid());
            $paymentDetails = "Card payment authorized for {$senderName} ({$senderAccount}, Exp: {$validated['card_expiry']}).";
        }

        $fullShipping = trim(
            $validated['shipping_address']
            . (!empty($validated['city']) ? ', ' . $validated['city'] : '')
            . (!empty($validated['phone']) ? ' | Phone: ' . $validated['phone'] : '')
        );

        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $totalAmount,
            $fullShipping,
            $paymentMethod,
            $paymentProvider,
            $senderName,
            $senderAccount,
            $transactionId,
            $paymentDetails
        ) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $fullShipping,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'artwork_id' => $item->artwork_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->artwork->price,
                    'subtotal' => $item->artwork->price * $item->quantity,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'amount' => $totalAmount,
                'method' => $paymentProvider,
                'status' => 'pending',
                'sender_name' => $senderName,
                'sender_account' => $senderAccount,
                'transaction_id' => $transactionId,
                'payment_details' => $paymentDetails,
            ]);

            $cart->items()->delete();

            return $order;
        });

        if ($paymentMethod === 'online') {
            $methodLabel = strtoupper($paymentProvider);
            return redirect()
                ->route('orders.track', $order->id)
                ->with('success', "Live order #{$order->order_number} placed! Your {$methodLabel} payment (Rs. " . number_format($totalAmount) . ") has been recorded for studio confirmation.");
        }

        return redirect()
            ->route('orders.track', $order->id)
            ->with('success', 'Live order placed successfully! Cash on Delivery confirmed.');
    }

    public function testPayment($id)
    {
        return redirect()->route('orders.track', $id);
    }

    public function processTestPayment(Request $request, $id)
    {
        $request->validate([
            'result' => 'required|in:success,failed',
        ]);

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($id);

        $payment = Payment::where('order_id', $order->id)
            ->firstOrFail();

        if ($payment->status !== 'pending') {
            return redirect()
                ->route('orders.track', $order->id);
        }

        DB::transaction(function () use ($request, $order, $payment) {
            if ($request->result === 'success') {
                $payment->update([
                    'status' => 'completed',
                    'payment_details' => trim(($payment->payment_details ? $payment->payment_details . ' | ' : '') . 'Payment confirmed.'),
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'paid',
                ]);
            } else {
                $payment->update([
                    'status' => 'failed',
                    'payment_details' => trim(($payment->payment_details ? $payment->payment_details . ' | ' : '') . 'Payment failed.'),
                ]);

                $order->update([
                    'payment_status' => 'failed',
                ]);
            }
        });

        return redirect()
            ->route('orders.track', $order->id)
            ->with(
                $request->result === 'success' ? 'success' : 'error',
                $request->result === 'success'
                    ? 'Payment verified and order confirmed!'
                    : 'Payment failed. Please try again.'
            );
    }

    public function history()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.history', compact('orders'));
    }

    public function track($id)
    {
        $order = Order::with('items.artwork', 'payment')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.track', compact('order'));
    }
}
