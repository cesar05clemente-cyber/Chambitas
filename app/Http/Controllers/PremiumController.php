<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PremiumController extends Controller
{
    public function index()
    {
        return view('premium.planes');
    }

    public function checkout(Request $request)
    {
        $plan = $request->query('plan', 'standard'); // Default to standard

        if ($plan === 'pro') {
            $planTitle = 'Plan Chambeador PRO (Mensual)';
            $total = 450.00;
        } else {
            $planTitle = 'Plan Chambeador Estándar (Mensual)';
            $total = 300.00;
            $plan = 'standard';
        }

        // Calculate breakdown (assuming 16% IVA included)
        $base = $total / 1.16;
        $iva = $total - $base;

        return view('premium.checkout', compact('plan', 'planTitle', 'total', 'base', 'iva'));
    }

    public function processPayment(Request $request)
    {
        // Mock payment processing
        // TODO: Implement actual Stripe/MercadoPago logic here
        return redirect()->route('chambeador.premium.success');
    }

    public function success()
    {
        return view('premium.success');
    }
}
