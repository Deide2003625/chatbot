@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

  <!-- Gestion des clés API clients -->
  <div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
      <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
      </svg>
      Gestion des clés API clients
    </h2>
    
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner un client</label>
      <select id="client-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">-- Choisir un client --</option>
        @foreach($clients as $client)
          <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
        @endforeach
      </select>
    </div>

    <div id="api-keys-form" class="hidden space-y-4">
      <form action="{{ url('/admin/api-keys') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" id="selected-client-id" name="client_id">
        
        <!-- Sélection du fournisseur -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Fournisseur IA principal</label>
          <select name="ai_provider" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="groq">🚀 Groq (Recommandé - Gratuit)</option>
            <option value="openai">🤖 OpenAI (GPT-4, GPT-3.5)</option>
            <option value="anthropic">🧠 Anthropic (Claude)</option>
          </select>
        </div>

        <!-- Configuration Groq -->
        <div class="border rounded-lg p-4 border-gray-200">
          <h3 class="font-semibold mb-3 flex items-center">
            <span class="mr-2">🚀</span> Groq API
          </h3>
          <input 
            type="password" 
            name="groq_api_key" 
            placeholder="gsk_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-2"
          >
          <p class="text-xs text-gray-500">
            <a href="https://console.groq.com" target="_blank" class="underline">Obtenir une clé Groq</a> - Gratuit et rapide
          </p>
        </div>

        <!-- Configuration OpenAI -->
        <div class="border rounded-lg p-4 border-gray-200">
          <h3 class="font-semibold mb-3 flex items-center">
            <span class="mr-2">🤖</span> OpenAI API
          </h3>
          <input 
            type="password" 
            name="openai_api_key" 
            placeholder="sk-xxxxxxxxxxxxxxxxxxxxxxxx" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-2"
          >
          <p class="text-xs text-gray-500">
            <a href="https://platform.openai.com/api-keys" target="_blank" class="underline">Obtenir une clé OpenAI</a> - Payant mais très puissant
          </p>
        </div>

        <!-- Configuration Anthropic -->
        <div class="border rounded-lg p-4 border-gray-200">
          <h3 class="font-semibold mb-3 flex items-center">
            <span class="mr-2">🧠</span> Anthropic API
          </h3>
          <input 
            type="password" 
            name="anthropic_api_key" 
            placeholder="sk-ant-xxxxxxxxxxxxxxxxxxxxxxxx" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-2"
          >
          <p class="text-xs text-gray-500">
            <a href="https://console.anthropic.com/" target="_blank" class="underline">Obtenir une clé Anthropic</a> - Claude AI
          </p>
        </div>

        <!-- Sélection du modèle -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Modèle IA (optionnel)</label>
          <select name="selected_model" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Auto (recommandé)</option>
            <option value="llama-3.3-70b-versatile">Llama 3.3 70B ✅</option>
            <option value="llama-3.1-70b-versatile">Llama 3.1 70B ❌ (Obsolète)</option>
            <option value="mixtral-8x7b-32768">Mixtral 8x7B ❌ (Obsolète)</option>
            <option value="gpt-4">GPT-4</option>
            <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
            <option value="claude-3-sonnet-20240229">Claude 3 Sonnet</option>
            <option value="claude-3-haiku-20240307">Claude 3 Haiku</option>
          </select>
        </div>

        <!-- Actions -->
        <div class="flex space-x-4">
          <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
            💾 Enregistrer les clés API
          </button>
          <button type="submit" name="remove_keys" value="1" class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition">
            🗑️ Supprimer toutes les clés
          </button>
        </div>
      </form>
    </div>

    <!-- Messages de session -->
    @if(session('success'))
      <div class="mt-4 bg-green-50 border-l-4 border-green-600 p-4 rounded">
        <p class="text-green-800 text-sm">✅ {{ session('success') }}</p>
      </div>
    @endif

    @if(session('error'))
      <div class="mt-4 bg-red-50 border-l-4 border-red-600 p-4 rounded">
        <p class="text-red-800 text-sm">❌ {{ session('error') }}</p>
      </div>
    @endif
  </div>

  <!-- Gestion des prix et crédits -->
  <div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
      <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      Gestion des tarifs et crédits
    </h2>
    
    <form action="{{ url('/admin/pricing/update') }}" method="POST" class="space-y-6">
      @csrf
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Pack Starter -->
        <div class="border rounded-lg p-4 bg-gray-50">
          <h3 class="font-semibold text-gray-800 mb-3">Pack Starter</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Crédits</label>
              <input type="number" name="starter_credits" value="{{ $pricingConfig['starter']['credits'] ?? 1500 }}" min="100" step="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Messages (optionnel)</label>
              <input type="number" name="starter_messages" value="{{ $pricingConfig['starter']['messages'] ?? 300 }}" min="1" step="1" placeholder="Auto" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€)</label>
              <input type="number" name="starter_price" value="{{ $pricingConfig['starter']['price'] ?? 15 }}" min="1" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="text-xs text-gray-500">
              @if($pricingConfig['starter']['messages'])
                {{ $pricingConfig['starter']['messages'] }} messages définis
              @else
                ~{{ number_format(($pricingConfig['starter']['credits'] ?? 1500) / ($pricingConfig['credits_per_message'] ?? 5)) }} messages (auto)
              @endif
            </div>
          </div>
        </div>

        <!-- Pack Pro -->
        <div class="border rounded-lg p-4 bg-blue-50 border-blue-200">
          <h3 class="font-semibold text-blue-800 mb-3">Pack Pro</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Crédits</label>
              <input type="number" name="pro_credits" value="{{ $pricingConfig['pro']['credits'] ?? 11000 }}" min="100" step="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Messages (optionnel)</label>
              <input type="number" name="pro_messages" value="{{ $pricingConfig['pro']['messages'] ?? 2200 }}" min="1" step="1" placeholder="Auto" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€)</label>
              <input type="number" name="pro_price" value="{{ $pricingConfig['pro']['price'] ?? 99 }}" min="1" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="text-xs text-gray-500">
              @if($pricingConfig['pro']['messages'])
                {{ $pricingConfig['pro']['messages'] }} messages définis
              @else
                ~{{ number_format(($pricingConfig['pro']['credits'] ?? 11000) / ($pricingConfig['credits_per_message'] ?? 5)) }} messages (auto)
              @endif
            </div>
          </div>
        </div>

        <!-- Pack Business -->
        <div class="border rounded-lg p-4 bg-purple-50 border-purple-200">
          <h3 class="font-semibold text-purple-800 mb-3">Pack Business</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Crédits</label>
              <input type="number" name="business_credits" value="{{ $pricingConfig['business']['credits'] ?? 25000 }}" min="100" step="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Messages (optionnel)</label>
              <input type="number" name="business_messages" value="{{ $pricingConfig['business']['messages'] ?? 5000 }}" min="1" step="1" placeholder="Auto" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€)</label>
              <input type="number" name="business_price" value="{{ $pricingConfig['business']['price'] ?? 199 }}" min="1" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="text-xs text-gray-500">
              @if($pricingConfig['business']['messages'])
                {{ $pricingConfig['business']['messages'] }} messages définis
              @else
                ~{{ number_format(($pricingConfig['business']['credits'] ?? 25000) / ($pricingConfig['credits_per_message'] ?? 5)) }} messages (auto)
              @endif
            </div>
          </div>
        </div>

        <!-- Pack Enterprise -->
        <div class="border rounded-lg p-4 bg-orange-50 border-orange-200">
          <h3 class="font-semibold text-orange-800 mb-3">Pack Enterprise</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Crédits</label>
              <input type="number" name="enterprise_credits" value="{{ $pricingConfig['enterprise']['credits'] ?? 80000 }}" min="100" step="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Messages (optionnel)</label>
              <input type="number" name="enterprise_messages" value="{{ $pricingConfig['enterprise']['messages'] ?? 16000 }}" min="1" step="1" placeholder="Auto" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€)</label>
              <input type="number" name="enterprise_price" value="{{ $pricingConfig['enterprise']['price'] ?? 599 }}" min="1" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="text-xs text-gray-500">
              @if($pricingConfig['enterprise']['messages'])
                {{ $pricingConfig['enterprise']['messages'] }} messages définis
              @else
                ~{{ number_format(($pricingConfig['enterprise']['credits'] ?? 80000) / ($pricingConfig['credits_per_message'] ?? 5)) }} messages (auto)
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Paramètres supplémentaires -->
      <div class="border-t pt-6">
        <h3 class="font-semibold text-gray-800 mb-4">Paramètres généraux</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Crédits par message</label>
            <input type="number" name="credits_per_message" value="{{ $pricingConfig['credits_per_message'] ?? 13 }}" min="1" step="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">Nombre de crédits consommés par message</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alerte faible crédit</label>
            <input type="number" name="low_credit_alert" value="{{ $pricingConfig['low_credit_alert'] ?? 10 }}" min="0" step="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">Seuil d'alerte (crédits restants)</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Devise</label>
            <select name="currency" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
              <option value="EUR" {{ $pricingConfig['currency'] == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
              <option value="USD" {{ $pricingConfig['currency'] == 'USD' ? 'selected' : '' }}>USD ($)</option>
              <option value="GBP" {{ $pricingConfig['currency'] == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">Devise pour les paiements</p>
          </div>
        </div>
      </div>

      <div class="flex justify-end space-x-4">
        <button type="button" onclick="resetToDefaults()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition">
          🔄 Réinitialiser par défaut
        </button>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
          💾 Enregistrer les tarifs
        </button>
      </div>
    </form>

    <!-- Messages de session -->
    @if(session('success'))
      <div class="mt-4 bg-green-50 border-l-4 border-green-600 p-4 rounded">
        <p class="text-green-800 text-sm">✅ {{ session('success') }}</p>
      </div>
    @endif

    @if(session('error'))
      <div class="mt-4 bg-red-50 border-l-4 border-red-600 p-4 rounded">
        <p class="text-red-800 text-sm">❌ {{ session('error') }}</p>
      </div>
    @endif
  </div>

  <!-- Créer un client -->
  <div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
      <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Créer un nouveau client
    </h2>
    <form action="{{ url('/admin/clients') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      @csrf
      <input type="text" name="name" placeholder="Nom" class="px-4 py-2 border border-gray-300 rounded-lg" required>
      <input type="email" name="email" placeholder="Email" class="px-4 py-2 border border-gray-300 rounded-lg" required>
      <input type="password" name="password" placeholder="Mot de passe" class="px-4 py-2 border border-gray-300 rounded-lg" required>
      <button type="submit" class="bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">Créer</button>
    </form>
  </div>

  <!-- Liste des clients -->
  <div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
      <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      Liste des clients
    </h2>
    @if($clients->count() > 0)
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Crédits</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Abonnement</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($clients as $client)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr($client->name, 0, 1)) }}
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ $client->name }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $client->email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 font-semibold">{{ number_format($client->credits ?? 0) }}</div>
                  <div class="text-xs text-gray-500">
                    @if($client->credits > 0)
                      {{ floor(($client->credits ?? 0) / config('pricing.credits_per_message', 5)) }} msgs restants
                    @else
                      0 msg restant
                    @endif
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  {{-- Mettre à jour le statut d'abonnement --}}
                  <?php $client->updateSubscriptionStatus(); ?>
                  
                  @if($client->subscription_status === 'abonné')
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                      <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                      </svg>
                      Abonné
                      @if($client->subscription_end_date)
                        <span class="ml-1 text-xs">({{ $client->getDaysRemainingInSubscription() }}j)</span>
                      @endif
                    </span>
                  @elseif($client->subscription_status === 'expiré')
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                      <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                      </svg>
                      Expiré
                    </span>
                  @else
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                      <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"></path>
                      </svg>
                      Inactif
                    </span>
                  @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">
                    @if($client->subscription_start_date)
                      <div class="text-xs text-gray-500">Début: {{ $client->subscription_start_date->format('d/m/Y') }}</div>
                    @endif
                    @if($client->subscription_end_date)
                      <div class="text-xs @if($client->subscription_status === 'expiré') text-red-600 @else text-green-600 @endif">
                        Fin: {{ $client->subscription_end_date->format('d/m/Y') }}
                      </div>
                    @else
                      <div class="text-xs text-gray-400">Aucun abonnement</div>
                    @endif
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <form action="{{ url('/admin/clients/'.$client->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="text-center py-8 text-gray-500">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun client</h3>
        <p class="mt-1 text-sm text-gray-500">Commencez par créer un nouveau client.</p>
      </div>
    @endif
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const clientSelect = document.getElementById('client-select');
  const apiKeysForm = document.getElementById('api-keys-form');
  const selectedClientId = document.getElementById('selected-client-id');
  
  clientSelect.addEventListener('change', function() {
    const clientId = this.value;
    
    if (clientId) {
      selectedClientId.value = clientId;
      apiKeysForm.classList.remove('hidden');
      
      // Charger les clés API existantes pour ce client
      fetch(`/admin/api-keys/${clientId}`)
        .then(response => response.json())
        .then(data => {
          if (data.ai_provider) {
            document.querySelector('select[name="ai_provider"]').value = data.ai_provider;
          }
          if (data.selected_model) {
            document.querySelector('select[name="selected_model"]').value = data.selected_model;
          }
          // Afficher les clés masquées si elles existent
          if (data.groq_api_key) {
            document.querySelector('input[name="groq_api_key"]').value = '••••••••••••••••••••••••••••••••';
          }
          if (data.openai_api_key) {
            document.querySelector('input[name="openai_api_key"]').value = '••••••••••••••••••••••••••••••••';
          }
          if (data.anthropic_api_key) {
            document.querySelector('input[name="anthropic_api_key"]').value = '••••••••••••••••••••••••••••••••';
          }
        })
        .catch(error => console.error('Erreur:', error));
    } else {
      apiKeysForm.classList.add('hidden');
      selectedClientId.value = '';
      // Reset form
      document.querySelector('form').reset();
    }
  });
});

// Fonction pour réinitialiser les tarifs par défaut
function resetToDefaults() {
  if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les tarifs aux valeurs par défaut ?')) {
    // Valeurs par défaut
    const defaults = {
      starter_credits: 1500,
      starter_price: 15,
      starter_messages: 300,
      pro_credits: 11000,
      pro_price: 99,
      pro_messages: 2200,
      business_credits: 25000,
      business_price: 199,
      business_messages: 5000,
      enterprise_credits: 80000,
      enterprise_price: 599,
      enterprise_messages: 16000,
      credits_per_message: 5,
      low_credit_alert: 10,
      currency: 'EUR'
    };
    
    // Appliquer les valeurs par défaut
    Object.keys(defaults).forEach(key => {
      const input = document.querySelector(`[name="${key}"]`);
      if (input) {
        input.value = defaults[key];
      }
    });
    
    // Mettre à jour l'affichage des messages estimés
    updateEstimatedMessages();
  }
}

// Fonction pour mettre à jour l'affichage des messages estimés
function updateEstimatedMessages() {
  const creditsPerMessage = document.querySelector('[name="credits_per_message"]').value || 5;
  
  // Mettre à jour chaque pack
  const packs = ['starter', 'pro', 'business', 'enterprise'];
  packs.forEach(pack => {
    const creditsInput = document.querySelector(`[name="${pack}_credits"]`);
    const messageDisplay = creditsInput?.closest('.border').querySelector('.text-xs.text-gray-500');
    
    if (creditsInput && messageDisplay) {
      const credits = parseInt(creditsInput.value) || 0;
      const messages = Math.floor(credits / creditsPerMessage);
      messageDisplay.textContent = `~${messages.toLocaleString()} messages`;
    }
  });
}

// Ajouter des écouteurs pour mettre à jour les messages estimés en temps réel
document.addEventListener('DOMContentLoaded', function() {
  const creditsInputs = document.querySelectorAll('[name$="_credits"], [name="credits_per_message"]');
  creditsInputs.forEach(input => {
    input.addEventListener('input', updateEstimatedMessages);
  });
});
</script>
@endsection
