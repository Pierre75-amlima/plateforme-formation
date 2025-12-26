<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Inscription;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->moovConfig = [
            'api_key' => env('MOOV_API_KEY', 'your_moov_api_key'),
            'api_secret' => env('MOOV_API_SECRET', 'your_moov_api_secret'),
            'base_url' => env('MOOV_BASE_URL', 'https://api.moov.africa'),
            'callback_url' => env('APP_URL', 'http://localhost:8000') . '/api/payment/callback/moov'
        ];

        $this->mtnConfig = [
            'api_key' => env('MTN_API_KEY', 'your_mtn_api_key'),
            'api_secret' => env('MTN_API_SECRET', 'your_mtn_api_secret'),
            'base_url' => env('MTN_BASE_URL', 'https://api.mtn.africa'),
            'callback_url' => env('APP_URL', 'http://localhost:8000') . '/api/payment/callback/mtn'
        ];

        $this->celtiisConfig = [
            'api_key' => env('CELTIIS_API_KEY', 'your_celtiis_api_key'),
            'api_secret' => env('CELTIIS_API_SECRET', 'your_celtiis_api_secret'),
            'base_url' => env('CELTIIS_BASE_URL', 'https://api.celtiis.africa'),
            'callback_url' => env('APP_URL', 'http://localhost:8000') . '/api/payment/callback/celtiis'
        ];
    }

    /**
     * Initier un paiement
     */
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:moov,mtn,celtiis',
            'amount' => 'required|numeric|min:100',
            'phone' => 'required|string',
            'inscription_id' => 'required|exists:inscriptions,id',
            'description' => 'required|string'
        ]);

        $provider = $request->provider;
        $amount = $request->amount;
        $phone = $request->phone;
        $inscriptionId = $request->inscription_id;
        $description = $request->description;

        try {
            switch ($provider) {
                case 'moov':
                    return $this->initiateMoovPayment($amount, $phone, $inscriptionId, $description);
                case 'mtn':
                    return $this->initiateMtnPayment($amount, $phone, $inscriptionId, $description);
                case 'celtiis':
                    return $this->initiateCeltiisPayment($amount, $phone, $inscriptionId, $description);
                default:
                    return response()->json(['error' => 'Fournisseur de paiement non supporté'], 400);
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'initiation du paiement', [
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Erreur lors de l\'initiation du paiement',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Callback pour les paiements
     */
    public function handleCallback(Request $request, $provider)
    {
        try {
            $data = $request->all();

            Log::info('Callback de paiement reçu', [
                'provider' => $provider,
                'data' => $data
            ]);

            switch ($provider) {
                case 'moov':
                    return $this->handleMoovCallback($data);
                case 'mtn':
                    return $this->handleMtnCallback($data);
                case 'celtiis':
                    return $this->handleCeltiisCallback($data);
                default:
                    return response()->json(['error' => 'Fournisseur non supporté'], 400);
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement du callback', [
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur de traitement'], 500);
        }
    }

    /**
     * Vérifier le statut d'un paiement
     */
    public function checkPaymentStatus($inscriptionId)
    {
        $inscription = Inscription::findOrFail($inscriptionId);

        return response()->json([
            'inscription_id' => $inscription->id,
            'payment_status' => $inscription->payment_status,
            'transaction_id' => $inscription->transaction_id ?? null,
            'paid_at' => $inscription->paid_at
        ]);
    }

    // Méthodes privées pour chaque fournisseur

    private function initiateMoovPayment($amount, $phone, $inscriptionId, $description)
    {
        $payload = [
            'amount' => $amount,
            'currency' => 'XAF',
            'phone' => $phone,
            'description' => $description,
            'callback_url' => $this->moovConfig['callback_url'],
            'reference' => 'AGRIVISION_' . $inscriptionId . '_' . time()
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getMoovToken(),
            'Content-Type' => 'application/json'
        ])->post($this->moovConfig['base_url'] . '/payments/initiate', $payload);

        if ($response->successful()) {
            $data = $response->json();

            // Mettre à jour l'inscription avec l'ID de transaction
            Inscription::where('id', $inscriptionId)->update([
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'payment_provider' => 'moov'
            ]);

            return response()->json([
                'success' => true,
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'message' => 'Paiement Moov initié avec succès'
            ]);
        }

        throw new \Exception('Erreur API Moov: ' . $response->body());
    }

    private function initiateMtnPayment($amount, $phone, $inscriptionId, $description)
    {
        $payload = [
            'amount' => $amount,
            'currency' => 'XAF',
            'phone' => $phone,
            'description' => $description,
            'callback_url' => $this->mtnConfig['callback_url'],
            'reference' => 'AGRIVISION_' . $inscriptionId . '_' . time()
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getMtnToken(),
            'Content-Type' => 'application/json'
        ])->post($this->mtnConfig['base_url'] . '/payments/initiate', $payload);

        if ($response->successful()) {
            $data = $response->json();

            Inscription::where('id', $inscriptionId)->update([
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'payment_provider' => 'mtn'
            ]);

            return response()->json([
                'success' => true,
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'message' => 'Paiement MTN initié avec succès'
            ]);
        }

        throw new \Exception('Erreur API MTN: ' . $response->body());
    }

    private function initiateCeltiisPayment($amount, $phone, $inscriptionId, $description)
    {
        $payload = [
            'amount' => $amount,
            'currency' => 'XAF',
            'phone' => $phone,
            'description' => $description,
            'callback_url' => $this->celtiisConfig['callback_url'],
            'reference' => 'AGRIVISION_' . $inscriptionId . '_' . time()
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getCeltiisToken(),
            'Content-Type' => 'application/json'
        ])->post($this->celtiisConfig['base_url'] . '/payments/initiate', $payload);

        if ($response->successful()) {
            $data = $response->json();

            Inscription::where('id', $inscriptionId)->update([
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'payment_provider' => 'celtiis'
            ]);

            return response()->json([
                'success' => true,
                'transaction_id' => $data['transaction_id'] ?? $payload['reference'],
                'message' => 'Paiement Celtiis initié avec succès'
            ]);
        }

        throw new \Exception('Erreur API Celtiis: ' . $response->body());
    }

    private function handleMoovCallback($data)
    {
        $transactionId = $data['transaction_id'] ?? null;
        $status = $data['status'] ?? 'failed';

        if ($transactionId) {
            $inscription = Inscription::where('transaction_id', $transactionId)->first();

            if ($inscription) {
                if ($status === 'success' || $status === 'completed') {
                    $inscription->update([
                        'payment_status' => 'completed',
                        'paid_at' => now()
                    ]);
                } else {
                    $inscription->update([
                        'payment_status' => 'failed'
                    ]);
                }
            }
        }

        return response()->json(['status' => 'callback_processed']);
    }

    private function handleMtnCallback($data)
    {
        $transactionId = $data['transaction_id'] ?? null;
        $status = $data['status'] ?? 'failed';

        if ($transactionId) {
            $inscription = Inscription::where('transaction_id', $transactionId)->first();

            if ($inscription) {
                if ($status === 'success' || $status === 'completed') {
                    $inscription->update([
                        'payment_status' => 'completed',
                        'paid_at' => now()
                    ]);
                } else {
                    $inscription->update([
                        'payment_status' => 'failed'
                    ]);
                }
            }
        }

        return response()->json(['status' => 'callback_processed']);
    }

    private function handleCeltiisCallback($data)
    {
        $transactionId = $data['transaction_id'] ?? null;
        $status = $data['status'] ?? 'failed';

        if ($transactionId) {
            $inscription = Inscription::where('transaction_id', $transactionId)->first();

            if ($inscription) {
                if ($status === 'success' || $status === 'completed') {
                    $inscription->update([
                        'payment_status' => 'completed',
                        'paid_at' => now()
                    ]);
                } else {
                    $inscription->update([
                        'payment_status' => 'failed'
                    ]);
                }
            }
        }

        return response()->json(['status' => 'callback_processed']);
    }

    // Méthodes d'authentification pour chaque API

    private function getMoovToken()
    {
        $response = Http::post($this->moovConfig['base_url'] . '/auth/token', [
            'api_key' => $this->moovConfig['api_key'],
            'api_secret' => $this->moovConfig['api_secret']
        ]);

        if ($response->successful()) {
            return $response->json()['access_token'];
        }

        throw new \Exception('Impossible d\'obtenir le token Moov');
    }

    private function getMtnToken()
    {
        $response = Http::post($this->mtnConfig['base_url'] . '/auth/token', [
            'api_key' => $this->mtnConfig['api_key'],
            'api_secret' => $this->mtnConfig['api_secret']
        ]);

        if ($response->successful()) {
            return $response->json()['access_token'];
        }

        throw new \Exception('Impossible d\'obtenir le token MTN');
    }

    private function getCeltiisToken()
    {
        $response = Http::post($this->celtiisConfig['base_url'] . '/auth/token', [
            'api_key' => $this->celtiisConfig['api_key'],
            'api_secret' => $this->celtiisConfig['api_secret']
        ]);

        if ($response->successful()) {
            return $response->json()['access_token'];
        }

        throw new \Exception('Impossible d\'obtenir le token Celtiis');
    }
}
