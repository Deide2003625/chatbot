@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <div class="flex justify-center">
      <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
      </div>
    </div>
    <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
      Paiement réussi !
    </h2>
    <p class="mt-2 text-center text-sm text-gray-600">
      Vos crédits ont été ajoutés à votre compte
    </p>
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 rounded-md p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-green-800">
                {{ session('success') }}
              </p>
            </div>
          </div>
        </div>
      @endif

      <div class="space-y-4">
        <div class="text-center">
          <p class="text-gray-600 mb-4">
            Vous pouvez maintenant utiliser vos nouveaux crédits pour discuter avec votre chatbot.
          </p>
          
          <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h3 class="text-sm font-medium text-gray-900 mb-2">Récapitulatif</h3>
            <div class="space-y-1 text-sm text-gray-600">
              <p>• Crédits ajoutés instantanément</p>
              <p>• Transaction sécurisée via FedaPay</p>
              <p>• Facture disponible dans votre historique</p>
            </div>
          </div>
        </div>

        <div class="space-y-3">
          <a href="{{ route('client.dashboard') }}" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Retour au dashboard
          </a>
          
          <a href="{{ route('client.dashboard') }}#credits" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Voir mes crédits
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
