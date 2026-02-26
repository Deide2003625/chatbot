@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 text-center">
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8">
    <div class="mb-6">
      <svg class="w-16 h-16 mx-auto text-yellow-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      <h1 class="text-3xl font-bold text-yellow-800 mb-2">Paiement annulé</h1>
      <p class="text-yellow-700 text-lg">Vous avez annulé le processus de paiement.</p>
    </div>
    
    <div class="bg-white rounded-lg p-6 mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Que s'est-il passé ?</h2>
      <p class="text-gray-600 mb-4">
        Le paiement a été annulé avant son achèvement. Aucun montant n'a été débité de votre compte.
      </p>
      
      <div class="grid md:grid-cols-2 gap-4 text-left">
        <div class="flex items-start space-x-3">
          <svg class="w-6 h-6 text-green-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
          </svg>
          <div>
            <h3 class="font-semibold text-gray-800">Réessayer le paiement</h3>
            <p class="text-gray-600 text-sm">Choisissez un pack et relancez le processus</p>
          </div>
        </div>
        <div class="flex items-start space-x-3">
          <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <div>
            <h3 class="font-semibold text-gray-800">Besoin d'aide ?</h3>
            <p class="text-gray-600 text-sm">Contactez notre support technique</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('client.dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition inline-flex items-center justify-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
        </svg>
        Choisir un pack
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
