<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
   public function successTransaction(Request $request)
{
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $provider->getAccessToken();

    $response = $provider->capturePaymentOrder($request->token);

    if ($response['status'] === 'COMPLETED') {

        $userId = $request->query('user_id');
        $user = \App\Models\User::find($userId);

        if ($user && $user->is_admin) {
            return redirect(env('FRONTEND_URL') . '/admin/dashboard?payment=success');
        }

        // User normal
        return redirect(env('FRONTEND_URL') . '/dashboard?payment=success');
    }

    return redirect(env('FRONTEND_URL') . '/cart?payment=failed');
}


    public function cancelTransaction()
    {
        return response()->json(['message' => 'Payment cancelled']);
    }
}
