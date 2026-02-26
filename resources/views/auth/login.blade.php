<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chatbot Platform - Login</title>
  <style>
    /* CSS intégré pour accès externe */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-image: url('/images/image1.JPG');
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
    
    .login-container {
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
      background-color: #fef2f2;
      color: #dc2626;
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
  
  <div class="login-container">
    <div class="logo-container">
      <svg xmlns="http://www.w3.org/2000/svg" class="logo" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 16V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8m0 0l4-4m0 0l4 4m4-4l4 4" />
      </svg>
      <h1 class="title">Chatbot Platform</h1>
    </div>

    @if ($errors->any())
      <div class="alert alert-red">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('login.perform') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input 
          type="email" 
          id="email"
          name="email" 
          value="{{ old('email') }}" 
          placeholder="admin@chatbot.com" 
          class="form-input"
          required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Mot de passe</label>
        <input 
          type="password" 
          id="password"
          name="password" 
          placeholder="••••••••" 
          class="form-input"
          required
        >
      </div>

      <button type="submit" class="btn btn-primary">
        Se connecter
      </button>
    </form>

    <div class="text-center mt-2">
      <p class="text-sm text-gray-600">Pas encore de compte ? 
        <a href="{{ route('register') }}" class="link">S'inscrire</a>
      </p>
      <p class="text-sm text-gray-600 mt-2">
        <a href="{{ route('password.request') }}" class="link">Mot de passe oublié ?</a>
      </p>
    </div>

<script>
(function() {
  window.chatbotConfig = { userId: 4 };
  var script = document.createElement("script");
  script.src = "http://127.0.0.1:8000/chatbot/chatbot-widget.js";
  document.body.appendChild(script);
})();
</script>
</body>
</html>
