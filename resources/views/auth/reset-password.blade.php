<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réinitialiser le mot de passe - Chatbot Platform</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center p-4">
  <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-md">
    <div class="flex items-center justify-center mb-8">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
      </svg>
      <h1 class="text-3xl font-bold text-gray-800">Réinitialiser le mot de passe</h1>
    </div>

    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
        <input type="email" name="email" required 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               value="{{ old('email', request('email')) }}" readonly>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe</label>
        <input type="password" name="password" required 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Entrez votre nouveau mot de passe (min. 8 caractères)">
        <p class="text-xs text-gray-500 mt-1">Le mot de passe doit contenir au moins 8 caractères.</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Confirmez votre nouveau mot de passe">
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
        Réinitialiser le mot de passe
      </button>
    </form>

    <div class="mt-6 text-center">
      <p class="text-sm text-gray-600">
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">← Retour à la connexion</a>
      </p>
    </div>
  </div>
</body>
</html>
