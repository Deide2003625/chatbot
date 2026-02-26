<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mot de passe oublié - Chatbot Platform</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center p-4">
  <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-md">
    <div class="flex items-center justify-center mb-8">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
      </svg>
      <h1 class="text-3xl font-bold text-gray-800">Mot de passe oublié</h1>
    </div>

    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('status'))
      <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
        {{ session('status') }}
      </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
      @csrf
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
        <input type="email" name="email" required 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Entrez votre adresse email">
        <p class="text-xs text-gray-500 mt-1">Nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
        Envoyer le lien de réinitialisation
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
