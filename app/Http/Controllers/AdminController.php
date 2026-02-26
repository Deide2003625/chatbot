<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller {
    public function index() {
        $clients = User::where('role', 'client')->get();
        
        // Mettre à jour les statuts d'abonnement pour tous les clients
        foreach ($clients as $client) {
            $client->updateSubscriptionStatus();
        }
        
        // Récupérer la configuration depuis Settings
        $pricingConfig = Settings::getPricingConfig();
        
        return view('admin.dashboard', compact('clients', 'pricingConfig'));
    }

    public function createClient(Request $request) {
        $request->validate([
            'name'=>'required', 'email'=>'required|email|unique:users', 'password'=>'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> $request->password,
            'role'=>'client'
        ]);

        return back()->with('success', 'Client créé avec succès');
    }

    public function deleteClient($id) {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Client supprimé');
    }

    /**
     * Récupérer les clés API d'un client
     */
    public function getClientApiKeys($id) {
        $client = User::findOrFail($id);
        
        return response()->json([
            'ai_provider' => $client->ai_provider,
            'selected_model' => $client->selected_model,
            'groq_api_key' => $client->groq_api_key,
            'openai_api_key' => $client->openai_api_key,
            'anthropic_api_key' => $client->anthropic_api_key,
            'api_key_expires_at' => $client->api_key_expires_at,
            'api_key_type' => $client->api_key_type,
        ]);
    }

    /**
     * Mettre à jour les clés API d'un client
     */
    public function updateClientApiKeys(Request $request) {
        try {
            $request->validate([
                'client_id' => 'required|exists:users,id',
                'ai_provider' => 'required|in:groq,openai,anthropic',
                'groq_api_key' => 'nullable|string|min:20|max:200|regex:/^gsk_[a-zA-Z0-9_-]+$/',
                'openai_api_key' => 'nullable|string|min:20|max:200|regex:/^sk-[a-zA-Z0-9_-]+$/',
                'anthropic_api_key' => 'nullable|string|min:20|max:200|regex:/^sk-ant-[a-zA-Z0-9_-]+$/',
                'selected_model' => 'nullable|string|max:100',
            ]);

            $client = User::findOrFail($request->client_id);
            
            Log::info('Admin API Key Update', [
                'admin_id' => auth()->id(),
                'client_id' => $client->id,
                'client_name' => $client->name,
                'ai_provider' => $request->ai_provider
            ]);

            // Si suppression de toutes les clés
            if ($request->has('remove_keys')) {
                $client->update([
                    'ai_provider' => 'groq',
                    'groq_api_key' => null,
                    'groq_api_key_encrypted' => null,
                    'openai_api_key' => null,
                    'openai_api_key_encrypted' => null,
                    'anthropic_api_key' => null,
                    'anthropic_api_key_encrypted' => null,
                    'selected_model' => null,
                    'api_key_expires_at' => null,
                    'api_key_type' => null,
                ]);
                
                return back()->with('success', 'Les clés API du client ' . $client->name . ' ont été supprimées avec succès.');
            }

            $updateData = [
                'ai_provider' => $request->ai_provider,
                'selected_model' => $request->selected_model,
            ];

            // Mettre à jour chaque clé API si fournie
            if ($request->groq_api_key && !str_starts_with($request->groq_api_key, '•••')) {
                $updateData['groq_api_key'] = '••••••••••••••••••••••••••••••••';
                $updateData['groq_api_key_encrypted'] = Crypt::encrypt($request->groq_api_key);
                $updateData['api_key_expires_at'] = now()->addDays(365);
                $updateData['api_key_type'] = 'groq';
            }

            if ($request->openai_api_key && !str_starts_with($request->openai_api_key, '•••')) {
                $updateData['openai_api_key'] = '••••••••••••••••••••••••••••••••';
                $updateData['openai_api_key_encrypted'] = Crypt::encrypt($request->openai_api_key);
                $updateData['api_key_expires_at'] = now()->addDays(365);
                $updateData['api_key_type'] = 'openai';
            }

            if ($request->anthropic_api_key && !str_starts_with($request->anthropic_api_key, '•••')) {
                $updateData['anthropic_api_key'] = '••••••••••••••••••••••••••••••••';
                $updateData['anthropic_api_key_encrypted'] = Crypt::encrypt($request->anthropic_api_key);
                $updateData['api_key_expires_at'] = now()->addDays(365);
                $updateData['api_key_type'] = 'anthropic';
            }

            $client->update($updateData);

            Log::info('Admin API Key Update Success', [
                'client_id' => $client->id,
                'provider' => $request->ai_provider
            ]);

            return back()->with('success', 'Les clés API du client ' . $client->name . ' ont été mises à jour avec succès. Le chatbot utilisera maintenant ' . ucfirst($request->ai_provider) . '.');

        } catch (\Exception $e) {
            Log::error('Admin API Key Update Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Erreur technique: ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour les tarifs des packs
     */
    public function updatePricing(Request $request) {
        try {
            $request->validate([
                'starter_credits' => 'required|integer|min:100',
                'starter_price' => 'required|numeric|min:1',
                'starter_messages' => 'nullable|integer|min:1',
                'pro_credits' => 'required|integer|min:100',
                'pro_price' => 'required|numeric|min:1',
                'pro_messages' => 'nullable|integer|min:1',
                'business_credits' => 'required|integer|min:100',
                'business_price' => 'required|numeric|min:1',
                'business_messages' => 'nullable|integer|min:1',
                'enterprise_credits' => 'required|integer|min:100',
                'enterprise_price' => 'required|numeric|min:1',
                'enterprise_messages' => 'nullable|integer|min:1',
                'credits_per_message' => 'required|integer|min:1',
                'low_credit_alert' => 'required|integer|min:0',
                'currency' => 'required|in:EUR,USD,GBP',
            ]);

            Log::info('Admin Pricing Update', [
                'admin_id' => auth()->id(),
                'data' => $request->all()
            ]);

            // Mettre à jour le fichier de configuration
            $configPath = config_path('pricing.php');
            
            // Sauvegarder dans la table Settings
            Settings::set('starter_credits', $request->starter_credits, 'integer', 'Crédits pour le pack Starter');
            Settings::set('starter_price', $request->starter_price, 'float', 'Prix du pack Starter en euros');
            Settings::set('starter_messages', $request->starter_messages ?: null, 'integer', 'Messages estimés pour le pack Starter');
            
            Settings::set('pro_credits', $request->pro_credits, 'integer', 'Crédits pour le pack Pro');
            Settings::set('pro_price', $request->pro_price, 'float', 'Prix du pack Pro en euros');
            Settings::set('pro_messages', $request->pro_messages ?: null, 'integer', 'Messages estimés pour le pack Pro');
            
            Settings::set('business_credits', $request->business_credits, 'integer', 'Crédits pour le pack Business');
            Settings::set('business_price', $request->business_price, 'float', 'Prix du pack Business en euros');
            Settings::set('business_messages', $request->business_messages ?: null, 'integer', 'Messages estimés pour le pack Business');
            
            Settings::set('enterprise_credits', $request->enterprise_credits, 'integer', 'Crédits pour le pack Enterprise');
            Settings::set('enterprise_price', $request->enterprise_price, 'float', 'Prix du pack Enterprise en euros');
            Settings::set('enterprise_messages', $request->enterprise_messages ?: null, 'integer', 'Messages estimés pour le pack Enterprise');
            
            Settings::set('credits_per_message', $request->credits_per_message, 'integer', 'Coût en crédits par message du chatbot');
            Settings::set('low_credit_alert', $request->low_credit_alert, 'integer', 'Seuil d\'alerte de crédits bas');
            Settings::set('currency', $request->currency, 'string', 'Devise utilisée');

            // Vider le cache de configuration et de l'application
            \Artisan::call('config:clear');
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');

            Log::info('Admin Pricing Update Success', [
                'admin_id' => auth()->id()
            ]);

            return back()->with('success', 'Les tarifs ont été mis à jour avec succès. Les nouveaux tarifs seront appliqués immédiatement sur les pages clients.');

        } catch (\Exception $e) {
            Log::error('Admin Pricing Update Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Erreur technique: ' . $e->getMessage());
        }
    }
}
