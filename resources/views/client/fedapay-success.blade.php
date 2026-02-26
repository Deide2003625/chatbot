@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 text-center">
  <div class="bg-green-50 border border-green-200 rounded-lg p-8">
    <div class="mb-6">
      <svg class="w-16 h-16 mx-auto text-green-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      <h1 class="text-3xl font-bold text-green-800 mb-2">🎉 Paiement réussi !</h1>
      <p class="text-green-700 text-lg">Vos crédits ont été ajoutés avec succès à votre compte.</p>
    </div>
    
    <div class="bg-white rounded-lg p-6 mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Que faire maintenant ?</h2>
      <div class="grid md:grid-cols-2 gap-4 text-left">
        <div class="flex items-start space-x-3">
          <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
          </svg>
          <div>
            <h3 class="font-semibold text-gray-800">Utiliser votre chatbot</h3>
            <p class="text-gray-600 text-sm">Intégrez le widget sur votre site web</p>
          </div>
        </div>
        <div class="flex items-start space-x-3">
          <svg class="w-6 h-6 text-purple-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
          </svg>
          <div>
            <h3 class="font-semibold text-gray-800">Ajouter du contenu</h3>
            <p class="text-gray-600 text-sm">Enrichissez votre base de connaissances</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('client.dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition inline-flex items-center justify-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Retour au tableau de bord
      </a>
      <button onclick="history.back()" class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition inline-flex items-center justify-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
        </svg>
        Page précédente
      </button>
    </div>
  </div>
</div>
@endsection
