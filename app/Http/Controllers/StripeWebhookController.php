<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Checkout\Session as StripeSession;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        // ── 1. Verificar firma del webhook ─────────────────────────────────
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (UnexpectedValueException $e) {
            Log::warning('Stripe Webhook: payload inválido', ['error' => $e->getMessage()]);
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe Webhook: firma inválida', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        // ── 2. Solo procesamos checkout.session.completed ──────────────────
        if ($event->type !== 'checkout.session.completed') {
            return response('Event ignored', 200);
        }

        $session = $event->data->object;

        // ── 3. Obtener email del cliente ───────────────────────────────────
        $email = $session->customer_details->email ?? $session->customer_email ?? null;

        if (!$email) {
            Log::error('Stripe Webhook: no se encontró email en el evento', ['session_id' => $session->id]);
            return response('No email found', 422);
        }

        // ── 4. Expandir line_items para obtener el price_id ────────────────
        Stripe::setApiKey(config('services.stripe.secret'));

        $fullSession = StripeSession::retrieve([
            'id'     => $session->id,
            'expand' => ['line_items'],
        ]);

        $priceId = $fullSession->line_items->data[0]->price->id ?? null;

        // ── 5. Determinar el plan según el price_id ────────────────────────
        $priceEstandar = config('services.stripe.price_estandar');
        $pricePro      = config('services.stripe.price_pro');

        if ($priceId === $pricePro) {
            $plan = 'pro';
        } elseif ($priceId === $priceEstandar) {
            $plan = 'estandar';
        } else {
            Log::warning('Stripe Webhook: price_id no reconocido', [
                'price_id' => $priceId,
                'email'    => $email,
            ]);
            return response('Unknown price', 422);
        }

        // ── 6. Actualizar usuario en la BD ─────────────────────────────────
        $updated = User::where('email', $email)->update(['plan' => $plan]);

        if ($updated === 0) {
            Log::warning('Stripe Webhook: usuario no encontrado en BD', ['email' => $email]);
            // Devolvemos 200 para que Stripe no reintente (el email simplemente no existe aún)
            return response('User not found', 200);
        }

        Log::info('Stripe Webhook: plan actualizado', [
            'email' => $email,
            'plan'  => $plan,
        ]);

        return response('OK', 200);
    }
}
