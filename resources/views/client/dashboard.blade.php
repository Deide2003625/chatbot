@extends('layouts.app')

@section('content')
<!-- Définir la fonction showTab dans le scope global pour être accessible depuis onclick -->
<script>
// Gestion des onglets - Définie immédiatement pour être disponible lors du clic
window.showTab = function(tabName) {
    console.log('showTab appelé avec:', tabName);
    
    localStorage.setItem('activeTab', tabName);
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('[id^="tab-"]').forEach(btn => {
        btn.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        btn.classList.add('text-gray-600');
    });
    
    const contentElement = document.getElementById('content-' + tabName);
    if (contentElement) {
        contentElement.classList.remove('hidden');
        console.log('Contenu affiché:', 'content-' + tabName);
    } else {
        console.error('Contenu non trouvé:', 'content-' + tabName);
    }
    
    const activeBtn = document.getElementById('tab-' + tabName);
    if (activeBtn) {
        activeBtn.classList.remove('text-gray-600');
        activeBtn.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        console.log('Bouton stylisé:', 'tab-' + tabName);
    } else {
        console.error('Bouton non trouvé:', 'tab-' + tabName);
    }
    
    console.log('showTab terminé pour:', tabName);
};
</script>

<div class="max-w-7xl mx-auto p-6">

  <!-- Messages de succès/erreur -->
  @if(session('success'))
  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
  </div>
  @endif

  @if(session('error'))
  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
    {{ session('error') }}
  </div>
  @endif

  @if($errors->any())
  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <!-- Navigation onglets -->
  <div class="bg-white rounded-lg shadow-md mb-6">
    <div class="flex border-b">
      <button onclick="showTab('profile')" id="tab-profile" class="px-6 py-3 font-semibold text-blue-600 border-b-2 border-blue-600">
        👤 Profil
      </button>
      <button onclick="showTab('knowledge')" id="tab-knowledge" class="px-6 py-3 font-semibold text-gray-600 hover:text-blue-600">
        📚 Base de connaissances
      </button>
      <button onclick="showTab('credits')" id="tab-credits" class="px-6 py-3 font-semibold text-gray-600 hover:text-blue-600">
        💳 Crédits & Abonnement
      </button>
      <button onclick="showTab('customization')" id="tab-customization" class="px-6 py-3 font-semibold text-gray-600 hover:text-blue-600">
        ⚙️ Personnalisation
      </button>
      <button onclick="showTab('integration')" id="tab-integration" class="px-6 py-3 font-semibold text-gray-600 hover:text-blue-600">
        🔗 Intégration
      </button>
    </div>
  </div>

  <!-- Onglet Profil -->
  <div id="content-profile" class="tab-content">
    <div class="bg-white rounded-lg shadow-md p-6">
      <h2 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
        Mon Profil
      </h2>
      <form action="{{ route('client.profile.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" value="{{ $user->email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" disabled>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe (laisser vide pour garder l'actuel)</label>
            <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
          Mettre à jour le profil
        </button>
      </form>
    </div>
  </div>

  <!-- Onglet Base de connaissances -->
  <div id="content-knowledge" class="tab-content hidden">
    <!-- Upload fichiers -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
        </svg>
        Uploader un fichier
      </h2>
      <p class="text-gray-600 mb-4 text-sm">Formats acceptés : TXT, PDF, DOC, DOCX (max 10 Mo)</p>
      <form action="{{ route('client.knowledge.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".txt,.pdf,.doc,.docx" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
          📤 Uploader
        </button>
      </form>
    </div>

    <!-- Ajouter texte -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Ajouter du contenu texte
      </h2>
      <form action="{{ route('client.knowledge.save') }}" method="POST" class="space-y-4">
        @csrf
       
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Contenu</label>
          <textarea
            name="content"
            rows="6"
            placeholder="Écrivez ici le contenu de votre base de connaissances...&#10;&#10;Exemple :&#10;Nos horaires d'ouverture sont du lundi au vendredi de 9h à 18h.&#10;Nous sommes situés au 123 rue Example."
            class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
            required
          ></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white rounded-lg py-2 px-6 hover:bg-blue-700 transition font-semibold">
          Ajouter à la base de connaissances
        </button>
      </form>
    </div>

    <!-- Liste des connaissances -->
    <div class="bg-white rounded-lg shadow-md p-6">
      <h2 class="text-xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
        </svg>
        Ma base de connaissances ({{ $knowledgeBases->count() }})
      </h2>
      
      @if($knowledgeBases->isEmpty())
        <div class="text-center py-8 text-gray-500">
          <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <p class="text-lg font-semibold">Aucune connaissance ajoutée</p>
          <p class="text-sm mt-2">Uploadez un fichier ou ajoutez du contenu pour commencer</p>
        </div>
      @else
        <div class="space-y-4">
          @foreach($knowledgeBases as $kb)
          <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                @if($kb->source)
                <p class="font-semibold text-gray-800 mb-2">📄 {{ $kb->source }}</p>
                @endif
                <p class="text-gray-600 text-sm">{{ Str::limit($kb->content, 200) }}</p>
                <p class="text-xs text-gray-400 mt-2">Ajouté le {{ $kb->created_at->format('d/m/Y à H:i') }}</p>
              </div>
              <form action="{{ route('client.knowledge.delete', $kb->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette connaissance ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 ml-4">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </form>
            </div>
          </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <!-- Onglet Crédits & Abonnement -->
  <div id="content-credits" class="tab-content hidden">
    <!-- Statut des crédits actuels -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
        </svg>
        Mes Crédits
      </h2>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-blue-600 font-medium">Crédits disponibles</p>
              <p class="text-2xl font-bold text-blue-900">{{ $user->credits ?? 0 }}</p>
            </div>
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-lg border border-green-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-green-600 font-medium">Messages utilisés</p>
              <p class="text-2xl font-bold text-green-900">{{ $user->messages_used ?? 0 }}</p>
            </div>
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-lg border border-purple-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-purple-600 font-medium">Statut</p>
              <p class="text-lg font-bold text-purple-900">
                @if($user->subscription_status === 'abonné')
                  ✅ Abonné
                @elseif($user->subscription_status === 'expiré')
                  ⚠️ Expiré
                @elseif($user->subscription_status === 'terminé')
                  🔴 Terminé
                @else
                  ❌ Inactif
                @endif
              </p>
              @if($user->subscription_status === 'abonné' && $user->subscription_end_date)
                <p class="text-xs text-purple-600 mt-1">
                  Jours restants: {{ $user->getDaysRemainingInSubscription() }} jours
                </p>
              @endif
            </div>
            <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </div>
    </div>

      <?php 
      // Déterminer si les boutons "Mettre à jour" doivent s'afficher
      $needsUpdate = false;
      $justUpdated = session('just_updated', false); // Vérifier si le client vient de faire une mise à jour
      $hasBeenSubscribed = $user->hasEverBeenSubscribed(); // Vérifier si le client a déjà été abonné
      
      // Si le client vient de faire une mise à jour, ne pas afficher les boutons
      if($justUpdated) {
          $needsUpdate = false;
      } elseif(!$hasBeenSubscribed) {
          // Si le client n'a jamais été abonné, afficher "S'ABONNER" (pas de mise à jour)
          $needsUpdate = false;
      } else {
          // Le client a déjà été abonné, vérifier les conditions de mise à jour
          // Crédits = 0
          if(($user->credits ?? 0) == 0) {
              $needsUpdate = true;
          }
          
          // Crédits ≤ 5 messages
          if(($user->credits ?? 0) <= (5 * \App\Models\Settings::get('credits_per_message', 1))) {
              $needsUpdate = true;
          }
          
          // Abonnement expire dans 3 jours ou moins
          if($user->isSubscriptionExpiringSoon()) {
              $needsUpdate = true;
          }
      }
      
      // Effacer la session après utilisation
      if($justUpdated) {
          session()->forget('just_updated');
      }
      ?>

      @if($user->subscription_status === 'expiré')
        <div class="mt-4 bg-red-50 border-l-4 border-red-600 p-4 rounded">
          <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
              <p class="text-red-800 font-semibold">❌ Abonnement expiré</p>
              <p class="text-red-700 text-sm">Votre abonnement a expiré. Renouvelez-le pour continuer à bénéficier de tous les services.</p>
            </div>
          </div>
        </div>
      @elseif($user->subscription_status === 'terminé')
        <div class="mt-4 bg-red-50 border-l-4 border-red-600 p-4 rounded">
          <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
              <p class="text-red-800 font-semibold">🔴 Crédits terminés</p>
              <p class="text-red-700 text-sm">Vos crédits sont épuisés. Achetez un nouveau pack pour continuer à utiliser le service.</p>
            </div>
          </div>
        </div>
      @endif

    <!-- Cartes de tarification -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-2xl font-bold mb-6 text-center">Choisissez votre pack de crédits</h2>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Pack Starter -->
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
          <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-gray-800 mb-2">Starter</h3>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format(\App\Models\Settings::get('starter_credits', 1500)) }}</div>
            <div class="text-sm text-gray-600">crédits</div>
            <div class="text-2xl font-bold text-blue-600 mt-3">{{ number_format(\App\Models\Settings::get('starter_price', 15)) }}€</div>
          </div>
          <ul class="space-y-2 mb-6 text-sm text-gray-600">
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              ~{{ number_format(\App\Models\Settings::get('starter_credits', 1500) / \App\Models\Settings::get('credits_per_message', 13)) }} messages
            </li>
            <li class="flex items-center">
              Support par email
            </li>
          </ul>
          @if($user->isSubscribed() && !$needsUpdate)
            <!-- Bouton masqué si abonné et pas besoin de mise à jour -->
          @elseif($needsUpdate)
            <!-- Bouton "Mettre à jour" si crédit = 0, crédit ≤ 5 messages, ou abonnement expire dans 3 jours -->
            <button 
              class="fedapay-btn w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold hover:bg-yellow-600 transition"
              data-credits="{{ \App\Models\Settings::get('starter_credits', 1500) }}" 
              data-price="{{ \App\Models\Settings::get('starter_price', 15) * 100 }}" 
              data-package="Starter"
            >
              METTRE À JOUR
            </button>
          @else
            <!-- Bouton normal "S'abonner" -->
            <button 
              class="fedapay-btn w-full bg-gray-600 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition"
              data-credits="{{ \App\Models\Settings::get('starter_credits', 1500) }}" 
              data-price="{{ \App\Models\Settings::get('starter_price', 15) * 100 }}" 
              data-package="Starter"
            >
              S'ABONNER
            </button>
          @endif
        </div>

        <!-- Pack Pro -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border-2 border-blue-300 hover:shadow-lg transition-shadow relative">
          <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
            POPULAIRE
          </div>
          <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-blue-800 mb-2">Pro</h3>
            <div class="text-3xl font-bold text-blue-900 mb-1">{{ number_format(\App\Models\Settings::get('pro_credits', 11000)) }}</div>
            <div class="text-sm text-blue-600">crédits</div>
            <div class="text-2xl font-bold text-blue-600 mt-3">{{ number_format(\App\Models\Settings::get('pro_price', 99)) }}€</div>
          </div>
          <ul class="space-y-2 mb-6 text-sm text-gray-700">
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              ~{{ number_format(\App\Models\Settings::get('pro_credits', 11000) / \App\Models\Settings::get('credits_per_message', 13)) }} messages
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              Support prioritaire
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              -34% économisés
            </li>
          </ul>
          @if($user->isSubscribed() && !$needsUpdate)
            <!-- Bouton masqué si abonné et pas besoin de mise à jour -->
          @elseif($needsUpdate)
            <!-- Bouton "Mettre à jour" si crédit = 0, crédit ≤ 5 messages, ou abonnement expire dans 3 jours -->
            <button 
              class="fedapay-btn w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold hover:bg-yellow-600 transition"
              data-credits="{{ \App\Models\Settings::get('pro_credits', 11000) }}" 
              data-price="{{ \App\Models\Settings::get('pro_price', 99) * 100 }}" 
              data-package="Pro"
            >
              🔄 METTRE À JOUR
            </button>
          @else
            <!-- Bouton normal "S'abonner" -->
            <button 
              class="fedapay-btn w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
              data-credits="{{ \App\Models\Settings::get('pro_credits', 11000) }}" 
              data-price="{{ \App\Models\Settings::get('pro_price', 99) * 100 }}" 
              data-package="Pro"
            >
              S'ABONNER
            </button>
          @endif
        </div>

        <!-- Pack Business -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200 hover:shadow-lg transition-shadow">
          <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-purple-800 mb-2">Business</h3>
            <div class="text-3xl font-bold text-purple-900 mb-1">{{ number_format(\App\Models\Settings::get('business_credits', 25000)) }}</div>
            <div class="text-sm text-purple-600">crédits</div>
            <div class="text-2xl font-bold text-purple-600 mt-3">{{ number_format(\App\Models\Settings::get('business_price', 199)) }}€</div>
          </div>
          <ul class="space-y-2 mb-6 text-sm text-gray-700">
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              ~{{ number_format(\App\Models\Settings::get('business_credits', 25000) / \App\Models\Settings::get('credits_per_message', 13)) }} messages
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              Support VIP
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              -47% économisés
            </li>
          </ul>
          @if($user->isSubscribed() && !$needsUpdate)
            <!-- Bouton masqué si abonné et pas besoin de mise à jour -->
          @elseif($needsUpdate)
            <!-- Bouton "Mettre à jour" si crédit = 0, crédit ≤ 5 messages, ou abonnement expire dans 3 jours -->
            <button 
              class="fedapay-btn w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold hover:bg-yellow-600 transition"
              data-credits="{{ \App\Models\Settings::get('business_credits', 25000) }}" 
              data-price="{{ \App\Models\Settings::get('business_price', 199) * 100 }}" 
              data-package="Business"
            >
              🔄 METTRE À JOUR
            </button>
          @else
            <!-- Bouton normal "S'abonner" -->
            <button 
              class="fedapay-btn w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition"
              data-credits="{{ \App\Models\Settings::get('business_credits', 25000) }}" 
              data-price="{{ \App\Models\Settings::get('business_price', 199) * 100 }}" 
              data-package="Business"
            >
              S'ABONNER
            </button>
          @endif
        </div>

        <!-- Pack Enterprise -->
        <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-6 border border-orange-200 hover:shadow-lg transition-shadow">
          <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-orange-800 mb-2">Enterprise</h3>
            <div class="text-3xl font-bold text-orange-900 mb-1">{{ number_format(\App\Models\Settings::get('enterprise_credits', 80000)) }}</div>
            <div class="text-sm text-orange-600">crédits</div>
            <div class="text-2xl font-bold text-orange-600 mt-3">{{ number_format(\App\Models\Settings::get('enterprise_price', 599)) }}€</div>
          </div>
          <ul class="space-y-2 mb-6 text-sm text-gray-700">
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              ~{{ number_format(\App\Models\Settings::get('enterprise_credits', 80000) / \App\Models\Settings::get('credits_per_message', 13)) }} messages
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              Support dédié
            </li>
            <li class="flex items-center">
              <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
              -60% économisés
            </li>
          </ul>
          @if($user->isSubscribed() && !$needsUpdate)
            <!-- Bouton masqué si abonné et pas besoin de mise à jour -->
          @elseif($needsUpdate)
            <!-- Bouton "Mettre à jour" si crédit = 0, crédit ≤ 5 messages, ou abonnement expire dans 3 jours -->
            <button 
              class="fedapay-btn w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold hover:bg-yellow-600 transition"
              data-credits="{{ \App\Models\Settings::get('enterprise_credits', 80000) }}" 
              data-price="{{ \App\Models\Settings::get('enterprise_price', 599) * 100 }}" 
              data-package="Enterprise"
            >
              🔄 METTRE À JOUR
            </button>
          @else
            <!-- Bouton normal "S'abonner" -->
            <button 
              class="fedapay-btn w-full bg-orange-600 text-white py-3 rounded-lg font-semibold hover:bg-orange-700 transition"
              data-credits="{{ \App\Models\Settings::get('enterprise_credits', 80000) }}" 
              data-price="{{ \App\Models\Settings::get('enterprise_price', 599) * 100 }}" 
              data-package="Enterprise"
            >
              S'ABONNER
            </button>
          @endif
        </div>
      </div>
    </div>

    <!-- Historique des achats -->
    <div class="bg-white rounded-lg shadow-md p-6">
      <h2 class="text-xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Historique des achats
      </h2>
      
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Pack</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Crédits</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Prix</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @if(isset($purchases) && $purchases->count() > 0)
              @foreach($purchases as $purchase)
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 text-sm text-gray-800">{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                  <td class="px-4 py-3 text-sm text-gray-800">{{ $purchase->package_name }}</td>
                  <td class="px-4 py-3 text-sm text-gray-800">+{{ $purchase->credits }}</td>
                  <td class="px-4 py-3 text-sm text-gray-800">{{ $purchase->price }}€</td>
                  <td class="px-4 py-3 text-sm">
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                      {{ $purchase->status === 'completed' ? 'abonné' : $purchase->status }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-sm">
                    <button 
                      onclick="deleteTransaction({{ $purchase->id }})"
                      class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition"
                      title="Supprimer cette transaction"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </td>
                </tr>
              @endforeach
            @else
              <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                  <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  <p class="text-lg font-semibold">Aucun achat effectué</p>
                  <p class="text-sm mt-2">Choisissez un pack ci-dessus pour commencer</p>
                </td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>


  <!-- Onglet Personnalisation -->
  <div id="content-customization" class="tab-content hidden">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
        </svg>
        Personnalisation du Chatbot
      </h2>
      
      <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded mb-6">
        <h3 class="font-semibold text-blue-900 mb-2">🎨 Options de personnalisation</h3>
        <p class="text-blue-800 mb-4">Personnalisez l'apparence et le comportement de votre chatbot.</p>
        
        <div class="space-y-4">
          <div class="bg-white p-4 rounded-lg border border-blue-200">
            <h4 class="font-semibold text-gray-800 mb-2">🎨 Couleurs du thème</h4>
            <p class="text-gray-600 text-sm">Choisissez les couleurs principales de votre chatbot</p>
          </div>
          
          <div class="bg-white p-4 rounded-lg border border-blue-200">
            <h4 class="font-semibold text-gray-800 mb-2">💬 Messages</h4>
            <p class="text-gray-600 text-sm">Personnalisez les messages d'accueil et les réponses</p>
          </div>
          
          <div class="bg-white p-4 rounded-lg border border-blue-200">
            <h4 class="font-semibold text-gray-800 mb-2">🔧 Comportement</h4>
            <p class="text-gray-600 text-sm">Configurez le comportement et les options du chatbot</p>
          </div>
        </div>
      </div>
      
      <div class="bg-yellow-50 border-l-4 border-yellow-600 p-4 rounded">
        <h3 class="font-semibold text-yellow-900 mb-2">⚠️ Note</h3>
        <p class="text-yellow-800 text-sm">Le module de personnalisation complet est en cours de développement. Les options de base seront bientôt disponibles.</p>
      </div>
    </div>
    
    <div id="chatbot-customizer-container"></div>
  </div>

  <!-- Onglet Intégration -->
  <div id="content-integration" class="tab-content hidden">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
        </svg>
        Script d'intégration du chatbot
      </h2>
      
      <p class="text-gray-600 mb-4">
        Copiez et collez ce code juste avant la balise <code class="bg-gray-100 px-2 py-1 rounded text-sm">&lt;/body&gt;</code> de votre site web :
      </p>
      
      <div class="relative">
        <pre id="integration-code" class="bg-gray-900 text-green-400 p-4 rounded-lg overflow-x-auto text-sm leading-relaxed">{{ '<script>
(function() {
  window.chatbotConfig = { userId: ' . $user->id . ' };
  var script = document.createElement("script");
  script.src = "' . url('chatbot/chatbot-widget.js') . '";
  document.body.appendChild(script);
})();
</script>' }}</pre>
        
        <button 
          onclick="copyIntegrationCode()"
          class="absolute top-2 right-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center text-sm"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
          <span id="copy-btn-text">Copier</span>
        </button>
      </div>
    </div>

    <!-- Guides d'intégration par plateforme -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-2xl font-bold mb-6 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        Guides d'intégration par plateforme
      </h2>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- React/Next.js -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-blue-600 font-bold text-sm">⚛️</span>
            </div>
            <h3 class="font-semibold text-gray-800">React / Next.js</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Créez un composant Chatbot :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto mb-3"><code>// components/Chatbot.jsx
"use client";

import { useEffect } from "react";

export default function Chatbot() {
  useEffect(() => {
    window.chatbotConfig = { userId: {{ $user->id }} };
    const script = document.createElement("script");
    script.src = "{{ url('chatbot/chatbot-widget.js') }}";
    script.async = true;
    document.body.appendChild(script);
  }, []);

  return null;
}</code></pre>
          <p class="text-sm text-gray-600">Utilisez-le dans votre layout :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto"><code>import Chatbot from "@/components/Chatbot";

export default function Layout({ children }) {
  return (
    &lt;body&gt;
      {children}
      &lt;Chatbot /&gt;
    &lt;/body&gt;
  );
}</code></pre>
        </div>

        <!-- Vue.js -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-green-600 font-bold text-sm">🟢</span>
            </div>
            <h3 class="font-semibold text-gray-800">Vue.js</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Créez un composant Chatbot :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto mb-3"><code>// components/Chatbot.vue
&lt;template&gt;
  &lt;div&gt;&lt;/div&gt;
&lt;/template&gt;

&lt;script setup&gt;
import { onMounted } from 'vue';

onMounted(() => {
  window.chatbotConfig = { userId: {{ $user->id }} }; 
  const script = document.createElement('script');
  script.src = '{{ url('chatbot/chatbot-widget.js') }}';
  script.async = true;
  document.body.appendChild(script);
});
&lt;/script&gt;</code></pre>
          <p class="text-sm text-gray-600">Utilisez-le dans App.vue :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto"><code>&lt;template&gt;
  &lt;div&gt;
    &lt;router-view /&gt;
    &lt;Chatbot /&gt;
  &lt;/div&gt;
&lt;/template&gt;

&lt;script setup&gt;
import Chatbot from './components/Chatbot.vue';
&lt;/script&gt;</code></pre>
        </div>

        <!-- Angular -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-red-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-red-600 font-bold text-sm">🔺</span>
            </div>
            <h3 class="font-semibold text-gray-800">Angular</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Créez un service et un composant :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto mb-3"><code>// services/chatbot.service.ts
import { Injectable } from '@angular/core';

@Injectable({
  providedIn: 'root'
})
export class ChatbotService {
  loadChatbot() {
    window.chatbotConfig = { userId: {{ $user->id }} };
    const script = document.createElement('script');
    script.src = '{{ url('chatbot/chatbot-widget.js') }}';
    script.async = true;
    document.body.appendChild(script);
  }
}</code></pre>
          <p class="text-sm text-gray-600">Utilisez dans app.component.ts :</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto"><code>import { Component, OnInit } from '@angular/core';
import { ChatbotService } from './services/chatbot.service';

@@@Component({
  selector: 'app-root',
  template: '&lt;router-outlet&gt;&lt;/router-outlet&gt;'
})
export class AppComponent implements OnInit {
  constructor(private chatbotService: ChatbotService) {}

  ngOnInit() {
    this.chatbotService.loadChatbot();
  }
}</code></pre>
        </div>

        <!-- WordPress -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-blue-600 font-bold text-sm">📝</span>
            </div>
            <h3 class="font-semibold text-gray-800">WordPress</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Méthode 1 : Plugin personnalisé</p>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto mb-3"><code>// Créez un plugin simple
&lt;?php
/*
Plugin Name: Mon Chatbot
*/
function mon_chatbot_script() {
    if (!is_admin()) {
        wp_enqueue_script('chatbot-widget', 
            '{{ url('chatbot/chatbot-widget.js') }}', 
            [], 
            null, 
            true
        );
        
        wp_add_inline_script('chatbot-widget', 'window.chatbotConfig = { "userId": {{ $user->id }} };');
    }
}
add_action('wp_enqueue_scripts', 'mon_chatbot_script');
?&gt;</code></pre>
          <p class="text-sm text-gray-600 mb-3">Méthode 2 : Via l'éditeur de thème</p>
          <p class="text-sm text-gray-600">Ajoutez le code dans <code>footer.php</code> avant <code>&lt;/body&gt;</code></p>
        </div>

        <!-- Shopify -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-green-600 font-bold text-sm">🛒</span>
            </div>
            <h3 class="font-semibold text-gray-800">Shopify</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Via l'éditeur de thème :</p>
          <ol class="text-sm text-gray-600 mb-3 list-decimal list-inside space-y-1">
            <li>Allez dans <strong>Boutique > Thèmes</strong></li>
            <li>Cliquez sur <strong>Personnaliser</strong></li>
            <li>Cliquez sur <strong>Actions > Modifier le code</strong></li>
            <li>Ouvrez <code>theme.liquid</code></li>
            <li>Ajoutez le code avant <code>&lt;/body&gt;</code></li>
          </ol>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto"><code>{% if customer %}
  {% assign user_id = customer.id %}
{% else %}
  {% assign user_id = 0 %}
{% endif %}

&lt;script&gt;
  window.chatbotConfig = { userId: {{ $user->id }} };
  var script = document.createElement("script");
  script.src = "{{ url('chatbot/chatbot-widget.js') }}";
  document.body.appendChild(script);
&lt;/script&gt;</code></pre>
        </div>

        <!-- Wix -->
        <div class="border border-gray-200 rounded-lg p-4 hover:border-purple-300 transition">
          <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
              <span class="text-purple-600 font-bold text-sm">🎨</span>
            </div>
            <h3 class="font-semibold text-gray-800">Wix</h3>
          </div>
          <p class="text-sm text-gray-600 mb-3">Via les paramètres du site :</p>
          <ol class="text-sm text-gray-600 mb-3 list-decimal list-inside space-y-1">
            <li>Allez dans <strong>Paramètres</strong></li>
            <li>Cliquez sur <strong>Avancé</strong></li>
            <li>Sélectionnez <strong>Code personnalisé</strong></li>
            <li>Ajoutez un <strong>Nouvel élément</strong></li>
            <li>Choisissez <strong>Code personnalisé</strong></li>
            <li>Collez le code et sélectionnez <strong>Bas de page</strong></li>
          </ol>
          <pre class="bg-gray-100 text-xs p-3 rounded overflow-x-auto"><code>&lt;script&gt;
  window.chatbotConfig = { userId: {{ $user->id }} };
  var script = document.createElement("script");
  script.src = "{{ url('chatbot/chatbot-widget.js') }}";
  document.body.appendChild(script);
&lt;/script&gt;</code></pre>
        </div>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
      <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded">
        <h3 class="font-semibold text-blue-900 mb-2">💡 Comment ça marche ?</h3>
        <ul class="list-disc list-inside text-blue-800 space-y-1 text-sm">
          <li>Ajoutez du contenu dans votre base de connaissances</li>
          <li>Copiez le script d'intégration ci-dessus</li>
          <li>Collez-le dans votre site web</li>
          <li>Le widget apparaît automatiquement !</li>
        </ul>
      </div>

      <div class="bg-green-50 border-l-4 border-green-600 p-4 rounded">
        <h3 class="font-semibold text-green-900 mb-2">✅ Compatible avec :</h3>
        <ul class="list-disc list-inside text-green-800 space-y-1 text-sm">
          <li>Sites HTML classiques</li>
          <li>WordPress, Shopify, Wix</li>
          <li>React, Vue, Angular</li>
          <li>Tout framework web moderne</li>
        </ul>
      </div>
    </div>
  </div>

</div>

<!-- Charger le SDK FedaPay officiel -->
<script src="https://cdn.fedapay.com/checkout.js?v=1.1.7"></script>

<!-- Charger le Customizer du Chatbot -->
<script src="{{ asset('chatbot/dashboard-customizer-simple.js') }}"></script>

<script>
  // Consolidé en un seul événement DOMContentLoaded pour éviter les conflits
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Initialisation complète du dashboard...');
    
    // 1. Initialisation des onglets
    console.log('📋 Initialisation des onglets...');
    const activeTab = localStorage.getItem('activeTab') || 'profile';
    showTab(activeTab);
    console.log('✅ Onglets initialisés avec:', activeTab);
    
    // 2. Initialisation FedaPay
    console.log('💳 Initialisation FedaPay...');
    if (typeof FedaPay !== 'undefined') {
        console.log('✅ SDK FedaPay chargé');
        
        const paymentButtons = document.querySelectorAll('.fedapay-btn');
        console.log(`📊 ${paymentButtons.length} boutons trouvés`);
        
        paymentButtons.forEach((button, index) => {
            const credits = button.dataset.credits;
            const price = button.dataset.price;
            const packageName = button.dataset.package;
            
            console.log(`⚙️ Initialisation bouton ${index + 1}: ${packageName}`);
            
            try {
                FedaPay.init(button, {
                    public_key: '{{ env("FEDAPAY_PUBLIC_KEY", "pk_sandbox_tZpVjcPmxZ4rI4jhhKVIpOSn") }}',
                    transaction: {
                        amount: parseInt(price),
                        description: `Pack ${packageName} - ${credits} crédits`
                    },
                    customer: {
                        email: '{{ auth()->user()->email }}',
                        lastname: '{{ auth()->user()->name }}'
                    },
                    callback: function(resp) {
                        console.log('💳 Callback FedaPay:', resp);
                        if (resp.status === 'approved' || resp.state === 'approved') {
                            window.location.href = '/client/fedapay/success?transaction_id=' + resp.id + '&status=approved&package=' + packageName + '&credits=' + credits + '&price=' + (price / 100);
                        } else {
                            console.log('❌ Paiement non approuvé:', resp);
                        }
                    },
                    onClose: function() {
                        console.log('🔒 FedaPay fermé par l\'utilisateur');
                    }
                });
                
                console.log(`✅ Bouton ${packageName} initialisé`);
                
            } catch (error) {
                console.error(`❌ Erreur initialisation ${packageName}:`, error);
            }
        });
        
        console.log('✅ Tous les boutons FedaPay sont prêts !');
    } else {
        console.error('❌ SDK FedaPay non chargé !');
    }
    
    // 3. Ajout des attributs data
    console.log('🏷️ Ajout des attributs data...');
    const userCreditsElement = document.querySelector('[data-user-credits]');
    if (userCreditsElement) {
        userCreditsElement.dataset.userCredits = '{{ $user->credits ?? 0 }}';
    }
    
    const packElements = document.querySelectorAll('.fedapay-btn');
    packElements.forEach(button => {
        const credits = button.dataset.credits;
        if (credits) {
            button.setAttribute('data-pack-credits', credits);
        }
    });
    
    const alertContainer = document.querySelector('.mt-4.bg-red-50, .mt-4.bg-yellow-50');
    if (alertContainer) {
        alertContainer.setAttribute('data-credits-info', 'true');
        alertContainer.dataset.userCredits = '{{ $user->credits ?? 0 }}';
    }
    
    console.log('✅ Attributs data ajoutés');
    console.log('🎉 Initialisation complète terminée !');
});
</script>

<!-- Copier le code d'intégration -->
<script>
function copyIntegrationCode() {
  const code = document.getElementById('integration-code');
  const codeText = code.textContent || code.innerText;
  
  navigator.clipboard.writeText(codeText).then(() => {
    const btn = event.target.closest('button');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Copié !';
    btn.classList.remove('bg-blue-600');
    btn.classList.add('bg-green-600');
    
    setTimeout(() => {
      btn.innerHTML = originalHTML;
      btn.classList.remove('bg-green-600');
      btn.classList.add('bg-blue-600');
    }, 2000);
  });
}

// Supprimer une transaction
function deleteTransaction(transactionId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cette transaction ? Cette action est irréversible.')) {
    fetch(`/client/transactions/${transactionId}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert(' Transaction supprimée avec succès');
        location.reload();
      } else {
        alert(' Erreur: ' + (data.error || 'Impossible de supprimer la transaction'));
      }
    })
    .catch(error => {
      console.error('Erreur:', error);
      alert(' Erreur de connexion. Veuillez réessayer.');
    });
  }
}
</script>
@endsection