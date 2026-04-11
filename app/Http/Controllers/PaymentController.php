<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Checkout\Session as StripeSession;
use Stripe\PaymentIntent;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Client\Payment\PaymentClient;

use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

use Illuminate\Support\Facades\Log;

use App\Services\WhatsappService;

class PaymentController extends Controller
{
    public function index(){

    }

    public function create(){

    }

    public function store(Request $request){

    }


    public function show(string $id){

    }

    public function edit(string $id){

    }

    public function update(Request $request, string $id){

    }

    public function destroy(string $id){

    }

    public function checkout(Request $request){
        MercadoPagoConfig::setAccessToken(config('services.mercadopago.token'));

        $request->validate([
            'user_address_id' => 'required|exists:shipping_addresses,id',
        ]);

        $cart = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'Tu carrito está vacío');
        }

        session(['user_address_id' => $request->user_address_id]);

        $items = [];

        foreach ($cart as $item) {
            $items[] = [
                "title" => $item->product->name,
                "quantity" => $item->quantity,
                "unit_price" => (float)$item->price,
                "currency_id" => "USD"
            ];
        }

        // Envío
        $items[] = [
            "title" => "Envío",
            "quantity" => 1,
            "unit_price" => 6.90,
            "currency_id" => "USD"
        ];

        $client = new PreferenceClient();

        try {
            $preference = $client->create([
                "items" => $items,
                "back_urls" => [
                    "success" => "https://pantomime-recipient-spongy.ngrok-free.dev/hapostore/public/checkout/success",
                    "failure" => "https://pantomime-recipient-spongy.ngrok-free.dev/hapostore/public/checkout/cancel",
                    "pending" => "https://pantomime-recipient-spongy.ngrok-free.dev/hapostore/public/checkout/pending",
                ],
                "auto_return" => "approved",
            ]);
        } catch (\MercadoPago\Exceptions\MPApiException $e) {
            dd([
                'status' => $e->getApiResponse()->getStatusCode(),
                'content' => $e->getApiResponse()->getContent()
            ]);
        } catch (\Exception $e) {
            dd($e->getApiResponse()->getContent());
        }
        // Guardamos el ID de la preferencia
        session(['mp_preference_id' => $preference->id]);

        return redirect($preference->init_point); // Redirige a Mercado Pago
    }

    public function success(Request $request)
        {
            $user = auth()->user();

            $paymentId = $request->get('payment_id');

            if (!$paymentId) {
                return redirect()->route('home')->with('error', 'Pago no válido');
            }

            MercadoPagoConfig::setAccessToken(config('services.mercadopago.token'));

            $paymentClient = new PaymentClient();
            $payment = $paymentClient->get($paymentId);

            if ($payment->status !== 'approved') {
                return redirect()->route('checkout.cancel')->with('error', 'Pago no aprobado');
            }

            $cart = Cart::where('user_id', $user->id)->with('product')->get();
            $addressId = session('user_address_id');

            if (!$addressId || $cart->isEmpty()) {
                return redirect()->route('home')->with('error', 'Error en el pedido');
            }

            $shippingCost = 6.90;
            $subTotal = $cart->sum(fn($item) => $item->price * $item->quantity);
            $total = $subTotal + $shippingCost;

            DB::beginTransaction();

            try {
                $order = Order::create([
                    'user_id' => $user->id,
                    'user_address_id' => $addressId,
                    'total_price' => $total,
                    'status' => 'paid',
                ]);

                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'subtotal' => $item->price * $item->quantity,
                    ]);
                }

                Cart::where('user_id', $user->id)->delete();

                DB::commit();
                session()->forget('user_address_id');

                // 💳 Guardar pago
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'mercadopago',
                    'amount' => $payment->transaction_amount,
                    'transaction_id' => $payment->id,
                    'transaction_json' => json_encode($payment),
                    'status' => $payment->status,
                ]);

                // 📧 Email
                Mail::to($user->email)->send(new OrderConfirmationMail($order));

                // 📲 WhatsApp (igual que tu código)
                $whatsapp = new WhatsappService();

                $message = "*¡Hola {$user->name}!*\n\n";
                $message .= "🧾 *Gracias por tu compra*\n";
                $message .= "📌 Orden #{$order->id} - Total: $" . number_format($order->total_price, 2);

                $whatsapp->sendMessage($user->phone, $message);

                return view('cart.success', compact('order'));

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->route('checkout.cancel')->with('error', 'Error al procesar el pedido');
            }
    }

    public function cancel(){
        return view('cart.cancel');
    }

    public function pending(){
    return view('cart.pending');
}
}
