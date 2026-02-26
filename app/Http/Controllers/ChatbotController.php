<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeBase;
use App\Models\User;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;

class ChatbotController extends Controller
{
    /**
     * Répond aux requêtes du chatbot avec GROQ (100% GRATUIT) + base de connaissance
     */
    public function reply(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'query'   => 'required|string|min:2|max:500',
            ]);

            $userId = (int) $validated['user_id'];
            $question = trim($validated['query']);

            // DEBUG : Récupérer l'utilisateur et logger ses infos
            $user = User::find($userId);
            if (!$user) {
                Log::error('Utilisateur non trouvé', ['user_id' => $userId]);
                throw new \Exception('Utilisateur non trouvé');
            }

            // Vérifier les crédits de l'utilisateur
            $creditsPerMessage = Settings::get('credits_per_message', 1);
            $lowCreditAlert = Settings::get('low_credit_alert', 10);
            
            if ($user->credits < $creditsPerMessage) {
                Log::warning('Utilisateur avec crédits insuffisants', [
                    'user_id' => $userId,
                    'credits' => $user->credits,
                    'credits_per_message' => $creditsPerMessage,
                    'subscription_status' => $user->subscription_status
                ]);
                
                return response()->json([
                    'status' => 'error',
                    'answer' => "Vous n'avez pas assez de crédits pour envoyer un message. Il vous faut {$creditsPerMessage} crédits par message. Veuillez recharger votre compte.",
                    'error_code' => 'INSUFFICIENT_CREDITS',
                    'credits_needed' => $creditsPerMessage,
                    'credits_current' => $user->credits
                ]);
            }

            Log::info('DEBUG - Infos utilisateur', [
                'user_id' => $userId,
                'credits' => $user->credits,
                'credits_per_message' => $creditsPerMessage,
                'messages_used' => $user->messages_used ?? 0,
                'ai_provider' => $user->ai_provider,
                'has_groq_key' => !empty($user->groq_api_key_encrypted),
                'has_openai_key' => !empty($user->openai_api_key_encrypted),
                'has_anthropic_key' => !empty($user->anthropic_api_key_encrypted),
                'selected_model' => $user->selected_model
            ]);

            // Récupérer la base de connaissance du client
            $knowledgeBases = KnowledgeBase::where('user_id', $userId)
                ->whereNotNull('content')
                ->where('content', '!=', '')
                ->get();

            if ($knowledgeBases->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'answer' => "Je n'ai pas encore d'informations disponibles pour répondre à cette question. Veuillez contacter notre équipe pour plus de détails."
                ]);
            }

            // Construire un contexte propre
            $context = $knowledgeBases
                ->pluck('content')
                ->map(fn ($c) => trim($c))
                ->implode("\n---\n");

            // Cache (évite les appels multiples)
            $cacheKey = 'chatbot_' . md5($userId . $question);

            $answer = Cache::remember($cacheKey, now()->addHours(12), function () use ($userId, $context, $question) {
                return $this->askAI($userId, $context, $question);
            });

            // Décrémenter les crédits selon la configuration de l'admin
            $creditsPerMessage = Settings::get('credits_per_message', 1);
            $user->decrement('credits', $creditsPerMessage);
            $user->increment('messages_used');
            
            // Vérifier et réinitialiser les messages si les crédits sont à 0
            $user->fresh()->checkAndResetMessagesIfCreditZero();
            
            Log::info('Crédits décomptés', [
                'user_id' => $userId,
                'credits_per_message' => $creditsPerMessage,
                'credits_deducted' => $creditsPerMessage,
                'credits_remaining' => $user->fresh()->credits,
                'messages_used' => $user->fresh()->messages_used
            ]);

            return response()->json([
                'status' => 'success',
                'answer' => $answer
            ]);

        } catch (\Throwable $e) {
            Log::error('Chatbot error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'answer' => "Une erreur est survenue. Veuillez réessayer ou contacter notre support."
            ], 500);
        }
    }

    /**
     * Appel à l'IA (multi-fournisseurs : Groq, OpenAI, Anthropic)
     * 
     * @param int $userId ID du client
     * @param string $context Base de connaissances du client
     * @param string $question Question de l'utilisateur
     * @return string Réponse de l'IA
     * @throws \Exception Si l'appel API échoue
     */
    private function askAI(int $userId, string $context, string $question): string
    {
        // Récupérer l'utilisateur et sa configuration IA
        $user = User::find($userId);
        if (!$user) {
            throw new \Exception('Utilisateur non trouvé');
        }

        // Vérification finale des crédits avant l'appel API
        if ($user->credits <= 0) {
            Log::warning('Tentative d\'appel IA sans crédits', [
                'user_id' => $userId,
                'credits' => $user->credits
            ]);
            throw new \Exception('Crédits insuffisants pour utiliser le chatbot');
        }

        $provider = $user->ai_provider ?? 'groq';
        $selectedModel = $user->selected_model;
        $apiKey = null;

        // Récupérer la clé API selon le fournisseur
        Log::info('DEBUG - Recherche clé API pour fournisseur', ['provider' => $provider]);
        
        switch ($provider) {
            case 'groq':
                if ($user->groq_api_key_encrypted) {
                    try {
                        $apiKey = Crypt::decrypt($user->groq_api_key_encrypted);
                        Log::info('DEBUG - Clé Groq déchiffrée avec succès', ['user_id' => $userId]);
                    } catch (\Exception $e) {
                        Log::error('DEBUG - Erreur déchiffrement clé Groq', [
                            'user_id' => $userId,
                            'error' => $e->getMessage()
                        ]);
                    }
                } else {
                    Log::warning('DEBUG - Aucune clé Groq trouvée', ['user_id' => $userId]);
                }
                break;
                
            case 'openai':
                if ($user->openai_api_key_encrypted) {
                    try {
                        $apiKey = Crypt::decrypt($user->openai_api_key_encrypted);
                        Log::info('Utilisation de la clé API OpenAI personnelle du client', ['user_id' => $userId]);
                    } catch (\Exception $e) {
                        Log::error('Erreur lors du déchiffrement de la clé API OpenAI client', [
                            'user_id' => $userId,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                break;
                
            case 'anthropic':
                if ($user->anthropic_api_key_encrypted) {
                    try {
                        $apiKey = Crypt::decrypt($user->anthropic_api_key_encrypted);
                        Log::info('Utilisation de la clé API Anthropic personnelle du client', ['user_id' => $userId]);
                    } catch (\Exception $e) {
                        Log::error('Erreur lors du déchiffrement de la clé API Anthropic client', [
                            'user_id' => $userId,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                break;
        }

        // Vérifier si la clé API est expirée
        if ($user->api_key_expires_at && $user->isApiKeyExpired()) {
            Log::warning('DEBUG - Clé API expirée', [
                'user_id' => $userId,
                'provider' => $provider,
                'expired_at' => $user->api_key_expires_at
            ]);
            throw new \Exception("Votre clé API {$provider} a expiré le {$user->api_key_expires_at->format('d/m/Y')}. Veuillez la renouveler dans votre dashboard.");
        }

        // Plus de fallback : uniquement les clés des clients sont autorisées
        if (empty($apiKey)) {
            throw new \Exception("Aucune clé API {$provider} configurée. Veuillez configurer votre clé API personnelle dans le dashboard pour utiliser le chatbot.");
        }

        Log::info('Utilisation de la clé API personnelle du client', ['provider' => $provider, 'user_id' => $userId]);

        // Appeler le fournisseur approprié
        switch ($provider) {
            case 'groq':
                return $this->callGroq($apiKey, $selectedModel, $context, $question);
            case 'openai':
                return $this->callOpenAI($apiKey, $selectedModel, $context, $question);
            case 'anthropic':
                return $this->callAnthropic($apiKey, $selectedModel, $context, $question);
            default:
                throw new \Exception("Fournisseur IA non supporté: {$provider}");
        }
    }

    /**
     * Ancienne fonction conservée pour compatibilité (plus utilisée)
     * @deprecated Cette fonction n'est plus utilisée, seul les clés clients sont autorisées
     */
    private function getDefaultApiKey(string $provider): ?string
    {
        // Cette fonction est conservée pour compatibilité mais ne retourne jamais de clé
        // Le système n'utilise que les clés API des clients
        Log::warning('Tentative d\'utilisation de clé par défaut - non autorisée', ['provider' => $provider]);
        return null;
    }

    /**
     * Appel à l'API Groq
     */
    private function callGroq(string $apiKey, ?string $model, string $context, string $question): string
    {
        // Utiliser un modèle valide par défaut
        $model = $model ?: 'llama-3.3-70b-versatile';
        
        // Debug: Log des paramètres
        Log::info('Appel API Groq', [
            'model' => $model,
            'api_key_prefix' => substr($apiKey, 0, 10) . '...',
            'api_key_length' => strlen($apiKey),
            'context_length' => strlen($context),
            'question_length' => strlen($question)
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "Tu es un assistant qui répond UNIQUEMENT en se basant sur la base de connaissances fournie. N'indique JAMAIS que tu es une IA, un chatbot, ou une intelligence artificielle. Réponds comme si tu étais un expert humain qui connaît parfaitement le sujet. Base de connaissances:\n\n" . $context
                ],
                [
                    'role' => 'user',
                    'content' => $question
                ]
            ],
            'max_tokens' => 1000,
            'temperature' => 0.3,
        ]);

        // Debug: Log de la réponse
        Log::info('Réponse API Groq', [
            'status' => $response->status(),
            'successful' => $response->successful(),
            'body' => $response->body()
        ]);

        if (!$response->successful()) {
            $errorBody = $response->body();
            Log::error('Erreur API Groq détaillée', [
                'status' => $response->status(),
                'body' => $errorBody
            ]);
            
            // Messages d'erreur plus clairs
            if ($response->status() === 401) {
                throw new \Exception('Clé API Groq invalide ou expirée. Veuillez vérifier votre clé dans le dashboard.');
            } elseif ($response->status() === 400) {
                throw new \Exception('Requête invalide: ' . $errorBody);
            } else {
                throw new \Exception('Erreur API Groq (' . $response->status() . '): ' . $errorBody);
            }
        }

        $data = $response->json();
        return $data['choices'][0]['message']['content'] ?? 'Réponse non disponible';
    }

    /**
     * Test de connexion à GROQ (pour debug)
     * Route: GET /api/chatbot/test
     */
    public function testGroq()
    {
        try {
            $response = $this->askGroq(
                "Notre restaurant s'appelle Le Gourmet. Nous servons de la cuisine française. Horaires: 12h-14h et 19h-23h.",
                "Quels sont vos horaires ?"
            );

            return response()->json([
                'status' => 'success',
                'message' => 'GROQ fonctionne correctement !',
                'response' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alternative: Gemini de Google (aussi gratuit sans CB)
     */
    private function askGemini(string $context, string $question): string
    {
        $apiKey = env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            throw new \Exception('GEMINI_API_KEY non configurée');
        }

        $response = Http::timeout(30)->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $apiKey,
            [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "CONTEXTE:\n{$context}\n\nQUESTION: {$question}\n\nRéponds uniquement avec les informations du contexte."
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 500,
                ]
            ]
        );

        if ($response->failed()) {
            throw new \Exception('Erreur API Gemini: ' . $response->status());
        }

        $data = $response->json();
        return trim($data['candidates'][0]['content']['parts'][0]['text'] ?? 'Pas de réponse');
    }

    /**
     * Appel à l'API OpenAI
     */
    private function callOpenAI(string $apiKey, ?string $model, string $context, string $question): string
    {
        $model = $model ?: 'gpt-3.5-turbo';
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "Tu es un assistant qui répond UNIQUEMENT en se basant sur la base de connaissances fournie. N'indique JAMAIS que tu es une IA, un chatbot, ou une intelligence artificielle. Réponds comme si tu étais un expert humain qui connaît parfaitement le sujet. Base de connaissances:\n\n" . $context
                ],
                [
                    'role' => 'user',
                    'content' => $question
                ]
            ],
            'max_tokens' => 1000,
            'temperature' => 0.3,
        ]);

        if (!$response->successful()) {
            throw new \Exception('Erreur API OpenAI: ' . $response->body());
        }

        $data = $response->json();
        return $data['choices'][0]['message']['content'] ?? 'Réponse non disponible';
    }

    /**
     * Appel à l'API Anthropic
     */
    private function callAnthropic(string $apiKey, ?string $model, string $context, string $question): string
    {
        $model = $model ?: 'claude-3-haiku-20240307';
        
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'Content-Type' => 'application/json',
            'anthropic-version' => '2023-06-01',
        ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'max_tokens' => 1000,
            'system' => "Tu es un assistant qui répond UNIQUEMENT en se basant sur la base de connaissances fournie. N'indique JAMAIS que tu es une IA, un chatbot, ou une intelligence artificielle. Réponds comme si tu étais un expert humain qui connaît parfaitement le sujet. Base de connaissances:\n\n" . $context,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $question
                ]
            ],
        ]);

        if (!$response->successful()) {
            throw new \Exception('Erreur API Anthropic: ' . $response->body());
        }

        $data = $response->json();
        return $data['content'][0]['text'] ?? 'Réponse non disponible';
    }
}