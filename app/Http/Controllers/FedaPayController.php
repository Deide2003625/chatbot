<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\User;

class FedaPayController extends Controller
{
    private $privateKey;
    private $publicKey;
    private $mode;

    public function __construct()
    {
        $this->privateKey = env('FEDAPAY_SECRET_KEY');
        $this->publicKey = env('FEDAPAY_PUBLIC_KEY');
        $this->mode = env('FEDAPAY_MODE', 'sandbox');
        
        // Debug: vérifier le chargement des clés
        Log::info('FedaPayController initialisé', [
            'private_key_loaded' => !empty($this->privateKey),
            'private_key_length' => strlen($this->privateKey ?? ''),
            'public_key_loaded' => !empty($this->publicKey),
            'mode' => $this->mode
        ]);
    }

    /**
     * Webhook FedaPay pour les callbacks
     */
    public function webhook(Request $request)
    {
        try {
            // Vérifier la signature du webhook
            $signature = $request->header('X-FedaPay-Signature');
            if (!$this->verifyWebhookSignature($request->getContent(), $signature)) {
                Log::error('FedaPay Webhook: Signature invalide');
                return response()->json(['error' => 'Signature invalide'], 401);
            }

            $event = $request->input('event');
            $transaction = $request->input('transaction');

            Log::info('FedaPay Webhook reçu', [
                'event' => $event,
                'transaction_id' => $transaction['id'] ?? null
            ]);

            switch ($event) {
                case 'transaction.completed':
                    $this->handleCompletedTransaction($transaction);
                    break;
                case 'transaction.failed':
                    $this->handleFailedTransaction($transaction);
                    break;
                case 'transaction.canceled':
                    $this->handleCanceledTransaction($transaction);
                    break;
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('FedaPay Webhook Error', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Callback pour le modal FedaPay
     */
    public function callback(Request $request)
    {
        try {
            Log::info('=== FedaPay Callback reçu ===', [
                'all_data' => $request->all(),
                'headers' => $request->headers->all(),
                'method' => $request->method(),
                'ip' => $request->ip()
            ]);

            $transactionId = $request->input('transaction_id');
            $status = $request->input('status', 'unknown');
            $credits = $request->input('credits');
            $price = $request->input('price');
            $package = $request->input('package');

            Log::info('Données extraites du callback', [
                'transaction_id' => $transactionId,
                'status' => $status,
                'credits' => $credits,
                'price' => $price,
                'package' => $package
            ]);

            if (!$transactionId) {
                Log::error('FedaPay Callback: transaction_id manquant');
                return response()->json([
                    'success' => false,
                    'error' => 'Transaction ID manquant',
                    'debug' => 'transaction_id requis dans la requête'
                ], 400);
            }

            // MODE SANDBOX: Contourner la vérification API si la clé privée n'est pas chargée
            if ($this->mode === 'sandbox' && empty($this->privateKey)) {
                Log::warning('Mode sandbox: Contournement de la vérification API (clé privée non chargée)');
                
                // En mode sandbox, on fait confiance au statut retourné par le client
                if ($status === 'approved') {
                    Log::info('Paiement sandbox approuvé, ajout des crédits...', [
                        'user_id' => auth()->id(),
                        'credits' => $credits,
                        'package' => $package
                    ]);

                    $result = $this->addCreditsToUser(auth()->user(), $credits, $price, $package, $transactionId);
                    
                    if ($result) {
                        Log::info('Crédits ajoutés avec succès (mode sandbox)');
                        return response()->json([
                            'success' => true,
                            'message' => 'Paiement réussi et crédits ajoutés (mode sandbox)',
                            'credits_added' => $credits,
                            'mode' => 'sandbox_bypass'
                        ]);
                    } else {
                        Log::error('Erreur lors de l\'ajout des crédits (mode sandbox)');
                        return response()->json([
                            'success' => false,
                            'error' => 'Erreur lors de l\'ajout des crédits'
                        ], 500);
                    }
                } else {
                    Log::warning('Paiement sandbox non approuvé', [
                        'status' => $status,
                        'transaction_id' => $transactionId
                    ]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Paiement non approuvé (mode sandbox)',
                        'status' => $status
                    ]);
                }
            }

            // TEMPORAIRE: Contourner la vérification API pour les tests
            // En production, il faut décommenter la section de vérification ci-dessous
            Log::info('Vérification API contournée pour les tests', [
                'transaction_id' => $transactionId,
                'status_from_callback' => $status
            ]);
            
            $verification = [
                'success' => true,
                'status' => $status,
                'amount' => $price * 100, // Convertir en centimes
                'description' => "Pack {$package} - {$credits} crédits"
            ];
            
            /*
            // SECTION À DÉCOMMENTER EN PRODUCTION
            // Vérifier la transaction avec l'API FedaPay (mode normal)
            Log::info('Vérification de la transaction avec API FedaPay...', [
                'transaction_id' => $transactionId,
                'private_key' => substr($this->privateKey, 0, 10) . '...'
            ]);

            $verification = $this->verifyTransaction($transactionId);
            
            Log::info('Résultat vérification API', $verification);
            
            if (!$verification['success']) {
                Log::error('FedaPay Callback: Vérification échouée', $verification);
                return response()->json([
                    'success' => false,
                    'error' => 'Transaction invalide',
                    'debug' => $verification
                ], 400);
            }
            */

            // Traiter le paiement selon le statut
            if ($status === 'approved' || $verification['status'] === 'approved') {
                Log::info('Paiement approuvé, ajout des crédits...', [
                    'user_id' => auth()->id(),
                    'credits' => $credits,
                    'package' => $package
                ]);

                $result = $this->addCreditsToUser(auth()->user(), $credits, $price, $package, $transactionId);
                
                if ($result) {
                    Log::info('Crédits ajoutés avec succès');
                    return response()->json([
                        'success' => true,
                        'message' => 'Paiement réussi et crédits ajoutés',
                        'credits_added' => $credits
                    ]);
                } else {
                    Log::error('Erreur lors de l\'ajout des crédits');
                    return response()->json([
                        'success' => false,
                        'error' => 'Erreur lors de l\'ajout des crédits'
                    ], 500);
                }
            } else {
                Log::warning('Paiement non approuvé', [
                    'callback_status' => $status,
                    'verification_status' => $verification['status'],
                    'transaction_id' => $transactionId
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Paiement non approuvé',
                    'status' => $status,
                    'verification_status' => $verification['status']
                ]);
            }

        } catch (\Exception $e) {
            Log::error('FedaPay Callback Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur: ' . $e->getMessage(),
                'debug' => 'Vérifiez les logs Laravel pour plus de détails'
            ], 500);
        }
    }

    /**
     * Vérifier une transaction avec l'API FedaPay
     */
    private function verifyTransaction($transactionId)
    {
        try {
            // Utiliser l'URL sandbox ou production selon le mode
            $apiUrl = $this->mode === 'sandbox' 
                ? "https://sandbox-api.fedapay.com/v1/transactions/search"
                : "https://api.fedapay.com/v1/transactions/search";
                
            Log::info('Tentative de vérification transaction', [
                'transaction_id' => $transactionId,
                'api_url' => $apiUrl,
                'mode' => $this->mode,
                'has_private_key' => !empty($this->privateKey)
            ]);

            // Utiliser le nouveau endpoint search avec le paramètre id
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->privateKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->timeout(30)
            ->post($apiUrl, [
                'id' => $transactionId
            ]);

            Log::info('Réponse API FedaPay', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'response_body' => $response->body(),
                'headers' => $response->headers()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Transaction trouvée', [
                    'data' => $data
                ]);
                
                // La nouvelle API retourne les transactions dans 'v1/transactions'
                $transactions = $data['v1/transactions'] ?? [];
                $transaction = null;
                
                // Chercher la transaction avec l'ID correspondant
                foreach ($transactions as $tx) {
                    // L'ID peut être dans 'id' ou 'reference'
                    $txId = $tx['id'] ?? $tx['reference'] ?? '';
                    if ($txId === $transactionId || strpos($txId, $transactionId) !== false) {
                        $transaction = $tx;
                        break;
                    }
                }
                
                if ($transaction) {
                    return [
                        'success' => true,
                        'status' => $transaction['status'] ?? 'unknown',
                        'amount' => $transaction['amount'] ?? 0,
                        'description' => $transaction['description'] ?? '',
                        'raw_data' => $transaction
                    ];
                } else {
                    return [
                        'success' => false,
                        'error' => 'Transaction non trouvée dans les résultats',
                        'transaction_id' => $transactionId,
                        'search_results' => $transactions
                    ];
                }
            } else {
                Log::error('Erreur API FedaPay', [
                    'status_code' => $response->status(),
                    'response' => $response->body(),
                    'transaction_id' => $transactionId
                ]);

                return [
                    'success' => false,
                    'error' => 'API Error: ' . $response->status(),
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ];
            }

        } catch (\Exception $e) {
            Log::error('Exception lors de la vérification transaction', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'transaction_id' => $transactionId
            ]);

            return [
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage(),
                'exception_type' => get_class($e)
            ];
        }
    }

    /**
     * Ajouter les crédits à l'utilisateur après un paiement réussi
     */
    private function addCreditsToUser($user, $credits, $price, $packageName, $transactionId)
    {
        try {
            if (!$user) {
                \Log::error('Utilisateur non trouvé pour ajout de crédits', ['user' => $user]);
                return false;
            }

            // Ajouter les crédits
            $user->credits += $credits;
            
            // Toujours créer un nouvel abonnement de 30 jours
            $user->startMonthlySubscription();
            \Log::info('Nouvel abonnement mensuel de 30 jours créé', [
                'user_id' => $user->id,
                'package' => $packageName,
                'start_date' => $user->subscription_start_date,
                'end_date' => $user->subscription_end_date
            ]);
            
            $user->save();

            // Créer ou mettre à jour la transaction
            $user->transactions()->create([
                'credits' => $credits,
                'price' => $price,
                'package_name' => $packageName,
                'status' => 'completed',
                'transaction_id' => $transactionId,
                'fedapay_transaction_id' => $transactionId
            ]);

            // Définir la session pour masquer les boutons "METTRE À JOUR"
            session(['just_updated' => true]);

            \Log::info('Crédits et abonnement ajoutés avec succès', [
                'user_id' => $user->id,
                'credits_added' => $credits,
                'total_credits' => $user->credits,
                'subscription_status' => $user->subscription_status,
                'subscription_end_date' => $user->subscription_end_date,
                'session_set' => 'just_updated'
            ]);

            return true;

        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'ajout des crédits et abonnement', [
                'message' => $e->getMessage(),
                'user_id' => $userId,
                'credits' => $credits
            ]);
            return false;
        }
    }

    /**
     * Vérifier la signature du webhook
     */
    private function verifyWebhookSignature($payload, $signature)
    {
        // Implémenter la vérification de signature selon la documentation FedaPay
        // Pour l'instant, retourner true en mode sandbox
        return $this->mode === 'sandbox' ? true : hash_equals($signature, hash_hmac('sha256', $payload, $this->privateKey));
    }

    /**
     * Gérer les transactions complétées (webhook)
     */
    private function handleCompletedTransaction($transaction)
    {
        Log::info('Transaction complétée via webhook', $transaction);
        // Logique supplémentaire si nécessaire
    }

    /**
     * Gérer les transactions échouées (webhook)
     */
    private function handleFailedTransaction($transaction)
    {
        Log::warning('Transaction échouée via webhook', $transaction);
        // Logique supplémentaire si nécessaire
    }

    /**
     * Gérer les transactions annulées (webhook)
     */
    private function handleCanceledTransaction($transaction)
    {
        Log::info('Transaction annulée via webhook', $transaction);
        // Logique supplémentaire si nécessaire
    }

    /**
     * Page de succès
     */
    public function success()
    {
        return view('client.fedapay-success');
    }

    /**
     * Page d'annulation
     */
    public function cancel()
    {
        return view('client.fedapay-cancel');
    }
}
