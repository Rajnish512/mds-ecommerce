<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use App\Services\PlaceOrder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public const STATES = [
        'Andaman and Nicobar Islands', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chandigarh',
        'Chhattisgarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Goa', 'Gujarat', 'Haryana',
        'Himachal Pradesh', 'Jammu and Kashmir', 'Jharkhand', 'Karnataka', 'Kerala', 'Ladakh', 'Lakshadweep',
        'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Puducherry',
        'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
        'West Bengal',
    ];

    public function __construct(private Cart $cart) {}

    public function show()
    {
        ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Your bag is empty.');
        }
        $totals = Cart::totals($lines);
        $states = self::STATES;

        return view('store.checkout', compact('lines', 'notices', 'totals', 'states'));
    }

    /** "+91 98765-43210", "098765 43210" and "9876543210" all become "9876543210". */
    public static function normalisePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }

    public function store(Request $request, PlaceOrder $placeOrder)
    {
        $request->merge(['phone' => self::normalisePhone($request->input('phone'))]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'address_line1' => 'required|string|max:200',
            'address_line2' => 'nullable|string|max:200',
            'city' => 'required|string|max:100',
            'state' => 'required|in:' . implode(',', self::STATES),
            'pincode' => ['required', 'regex:/^[1-9]\d{5}$/'],
            'notes' => 'nullable|string|max:500',
        ], [
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'pincode.regex' => 'Enter a valid 6-digit PIN code.',
        ]);

        // Re-check the bag first so the customer sees any changes before paying.
        ['notices' => $notices] = $this->cart->lines();
        if ($notices) {
            return redirect()->route('cart.show')
                ->with('error', 'Your bag changed. Please review it before placing your order.')
                ->with('cart_notices', $notices);
        }

        try {
            $order = $placeOrder->handle($this->cart->raw(), $data);
        } catch (ValidationException $e) {
            return redirect()->route('cart.show')->with('error', collect($e->errors())->flatten()->first());
        }

        $this->cart->clear();
        $request->session()->put('last_order', $order->order_number);

        return redirect()->route('order.thanks', $order->order_number);
    }

    public function thanks(Request $request, string $orderNumber)
    {
        // Only the browser that placed the order sees this page; others use tracking.
        if ($request->session()->get('last_order') !== $orderNumber) {
            return redirect()->route('order.track');
        }
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('store.thanks', compact('order'));
    }

    public function track()
    {
        return view('store.track', ['order' => null, 'searched' => false]);
    }

    /** POST so phone numbers never end up in URLs, logs or browser history. */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'order_number' => 'required|string|max:30',
            'phone' => 'required|string|max:20',
        ]);
        $phone = self::normalisePhone($data['phone']);
        $order = Order::with('items')
            ->where('order_number', strtoupper(trim($data['order_number'])))
            ->where('phone', $phone)
            ->first();

        return view('store.track', ['order' => $order, 'searched' => true]);
    }
}
