<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionRequest;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function showPaymentForm()
    {
        return view('user.payment_code');
    }

    public function verifyCode(Request $request)
    {
        $code = $request->code;
        $req = SubscriptionRequest::where('verification_code', $code)
            ->where('status', 'approved')
            ->first();

        if (!$req) {
            return back()->with('error', 'Invalid or expired code');
        }

        return view('user.payment', compact('req'));
    }

    public function pay(Request $request, $id)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $req = SubscriptionRequest::findOrFail($id);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => ['name' => $req->package->name],
                    'unit_amount' => $req->final_price * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', $req->id),
            'cancel_url' => route('user.dashboard'),
        ]);

        return redirect($session->url);
    }

    public function success($id)
    {
        $req = SubscriptionRequest::findOrFail($id);
        $req->status = 'paid';
        $req->start_date = now();
        $req->end_date = now()->addDays(30);
        $req->save();

        return redirect()->route('user.dashboard')->with('success', 'Payment successful!');
    }
}
