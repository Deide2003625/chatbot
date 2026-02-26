@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <div class="flex justify-center">
      <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </div>
    </div>
    <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
      Paiement annulé
    </h2>
    <p class="mt-2 text-center text-sm text-gray-600">
      Votre paiement n'a pas été complété
    </p>
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 rounded-md p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-red-800">
                {{ session('error') }}
              </p>
            </div>
          </div>
        </div>
      @endif

      <div class="space-y-4">
        <div class="text-center">
          <p class="text-gray-600 mb-4">
            Le paiement a été annulé. Aucun montant n'a été débité de votre compte.
          </p>
          
          <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <h3 class="text-sm font-medium text-yellow-800 mb-2">Que s'est-il passé ?</h3>
            <div class="space-y-1 text-sm text-yellow-700">
              <p>• Vous avez annulé le paiement manuellement</p>
              <p>• La session de paiement a expiré</p>
              <p>• Une erreur technique est survenue</p>
            </div>
          </div>

          <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-medium text-blue-800 mb-2">Besoin d'aide ?</h3>
            <div class="space-y-1 text-sm text-blue-700">
              <p>• Vérifiez votre connexion internet</p>
              <p>• Assurez-vous d'avoir des fonds disponibles</p>
              <p>• Contactez notre support si le problème persiste</p>
            </div>
          </div>
        </div>

        <div class="space-y-3">
          <a href="{{ route('client.dashboard') }}#credits" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Réessayer l'achat
          </a>
          
          <a href="{{ route('client.dashboard') }}" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Retour au dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
