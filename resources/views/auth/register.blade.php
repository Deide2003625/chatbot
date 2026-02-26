<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chatbot Platform - Inscription</title>
  <style>
    /* CSS intégré pour éviter l'erreur Vite */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-image: url('/images/image4.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      position: relative;
    }
    
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }
    
    .register-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border-radius: 1rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
      padding: 2.5rem;
      width: 100%;
      max-width: 30rem;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 2rem;
    }
    
    .logo {
      width: 3rem;
      height: 3rem;
      color: #2563eb;
      margin-right: 0.75rem;
    }
    
    .title {
      font-size: 1.875rem;
      font-weight: 700;
      color: #ffffff;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    }
    
    .form-group {
      margin-bottom: 1rem;
    }
    
    .form-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 500;
      color: #ffffff;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
      margin-bottom: 0.5rem;
    }
    
    .form-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 0.5rem;
      font-size: 0.875rem;
      background: rgba(255, 255, 255, 0.1);
      color: #ffffff;
      transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-input:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .btn {
      width: 100%;
      padding: 0.75rem;
      border: none;
      border-radius: 0.5rem;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.15s ease-in-out;
    }
    
    .btn-primary {
      background-color: #3b82f6;
      color: white;
    }
    
    .btn-primary:hover {
      background-color: #2563eb;
    }
    
    .alert {
      padding: 0.5rem;
      margin-bottom: 1rem;
      border-radius: 0.25rem;
      font-size: 0.875rem;
    }
    
    .alert-red {
      background-color: rgba(220, 38, 38, 0.1);
      color: #ffffff;
      border: 1px solid rgba(220, 38, 38, 0.3);
    }
    
    .text-center {
      text-align: center;
    }
    
    .text-sm {
      font-size: 0.875rem;
    }
    
    .text-gray-600 {
      color: #ffffff;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
    }
    
    .mt-2 {
      margin-top: 0.5rem;
    }
    
    .link {
      color: #60a5fa;
      text-decoration: none;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
    }
    
    .link:hover {
      text-decoration: underline;
    }
    
    /* Animation cerveau lumineux */
    .brain-container {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: -1;
      pointer-events: none;
    }
    
    .brain {
      width: 300px;
      height: 300px;
      position: relative;
      animation: rotate 10s linear infinite;
    }
    
    .brain::before {
      content: '🧠';
      font-size: 200px;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      filter: drop-shadow(0 0 30px rgba(100, 200, 255, 0.8))
              drop-shadow(0 0 60px rgba(100, 200, 255, 0.6))
              drop-shadow(0 0 90px rgba(100, 200, 255, 0.4));
      animation: pulse 2s ease-in-out infinite alternate;
    }
    
    @keyframes rotate {
      from {
        transform: rotate(0deg);
      }
      to {
        transform: rotate(360deg);
      }
    }
    
    @keyframes pulse {
      from {
        filter: drop-shadow(0 0 30px rgba(100, 200, 255, 0.8))
                drop-shadow(0 0 60px rgba(100, 200, 255, 0.6))
                drop-shadow(0 0 90px rgba(100, 200, 255, 0.4));
      }
      to {
        filter: drop-shadow(0 0 40px rgba(255, 100, 200, 0.9))
                drop-shadow(0 0 80px rgba(255, 100, 200, 0.7))
                drop-shadow(0 0 120px rgba(255, 100, 200, 0.5));
      }
    }
  </style>
</head>
<body>
  <!-- Animation cerveau lumineux -->
  <div class="brain-container">
    <div class="brain"></div>
  </div>
  
  <div class="register-container">
    <div class="logo-container">
      <svg xmlns="http://www.w3.org/2000/svg" class="logo" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
      </svg>
      <h1 class="title">Créer un compte</h1>
    </div>

    @if ($errors->any())
      <div class="alert alert-red">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('register.perform') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label" for="name">Nom complet/Nom de la société</label>
        <input type="text" name="name" required 
               class="form-input" id="name">
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input type="email" name="email" required 
               class="form-input" id="email">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Mot de passe</label>
        <input type="password" name="password" required 
               class="form-input" id="password">
      </div>

      <div class="form-group">
        <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required 
               class="form-input" id="password_confirmation">
      </div>

      <button type="submit" class="btn btn-primary">
        S'inscrire
      </button>
    </form>

    <div class="text-center mt-2">
      <p class="text-sm text-gray-600">Déjà un compte ? 
        <a href="{{ route('login') }}" class="link">Se connecter</a>
      </p>
    </div>
  </div>
</body>
</html>
