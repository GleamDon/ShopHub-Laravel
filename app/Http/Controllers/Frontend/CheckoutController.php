<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Charge;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = $this->getCart();
        
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('frontend.checkout.index', compact('cart'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->coupon_code)->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }

        if (!$coupon->isValid()) {
            return back()->with('error', 'This coupon is no longer valid.');
        }

        $cart = $this->getCart();
        $discount = $coupon->calculateDiscount($cart->subtotal);

        Session::put('coupon', [
            'code' => $coupon->code,
            'discount' => $discount,
        ]);

        return redirect()->route('checkout.index')->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        Session::forget('coupon');
        return redirect()->route('checkout.index');
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_first_name' => 'required|string|max:255',
            'shipping_last_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'payment_method' => 'required|in:stripe,cod',
        ]);

        $cart = $this->getCart();
        
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $shippingFee = $cart->subtotal >= 5000 ? 0 : 500;
        $discount = Session::get('coupon.discount', 0);
        $total = $cart->subtotal + $shippingFee - $discount;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'status' => 'pending',
                'subtotal' => $cart->subtotal,
                'discount_amount' => $discount,
                'coupon_code' => Session::get('coupon.code'),
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'shipping_address' => [
                    'first_name' => $request->shipping_first_name,
                    'last_name' => $request->shipping_last_name,
                    'email' => $request->shipping_email,
                    'phone' => $request->shipping_phone,
                    'address' => $request->shipping_address,
                    'city' => $request->shipping_city,
                    'state' => $request->shipping_state,
                    'zip' => $request->shipping_zip,
                    'country' => $request->shipping_country,
                ],
                'notes' => $request->notes,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->featured_image,
                    'price' => $item->product->current_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->product->current_price * $item->quantity,
                ]);

                $item->product->updateStock($item->quantity);
            }

            if ($request->payment_method === 'stripe') {
                Stripe::setApiKey(config('services.stripe.secret'));
                $charge = Charge::create([
                    'amount' => $total * 100,
                    'currency' => 'usd',
                    'source' => $request->stripe_token,
                    'description' => 'Order #' . $order->order_number,
                ]);

                if ($charge->status === 'succeeded') {
                    $order->payment_status = 'paid';
                    $order->status = 'processing';
                    $order->save();
                }
            }

            if (auth()->check() && Session::get('coupon.code')) {
                $coupon = Coupon::where('code', Session::get('coupon.code'))->first();
                if ($coupon) {
                    $coupon->incrementUsage();
                    $order->couponUsage()->create([
                        'coupon_id' => $coupon->id,
                        'user_id' => auth()->id(),
                        'order_id' => $order->id,
                    ]);
                }
            }

            $cart->clear();
            Session::forget('coupon');

            DB::commit();

            return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function success($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('frontend.checkout.success', compact('order'));
    }

    private function getCart()
    {
        return Cart::where('user_id', auth()->id())->first();
    }
}
