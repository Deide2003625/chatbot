<?php

// Configuration CORS sécurisée - à copier dans app/Http/Middleware/Cors.php

/*
🔒 CONFIGURATION SÉCURISÉE:

Remplacez votre méthode handle() par celle-ci:

public function handle(Request $request, Closure $next)
{
    // Domaines autorisés (à adapter selon vos besoins)
    $allowedOrigins = [
        'http://localhost:3000',        // React/Vue/Angular en dev
        'http://127.0.0.1:3000',       // Alternative localhost
        'http://127.0.0.1:8000',       // Votre serveur Laravel
        'http://192.168.100.54:8000',  // Votre IP locale
        'https://votre-domaine.com',   // Production
    ];
    
    $origin = $request->header('Origin');
    
    // Vérifier si l'origine est autorisée
    if (in_array($origin, $allowedOrigins)) {
        $headers['Access-Control-Allow-Origin'] = $origin;
    } else {
        // Option 1: Refuser les requêtes non autorisées
        return response()->json(['error' => 'Origin not allowed'], 403);
        
        // Option 2: N'autoriser que les requêtes same-origin
        // $headers['Access-Control-Allow-Origin'] = config('app.url');
    }
    
    $headers = [
        'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With, Accept',
        'Access-Control-Max-Age' => '86400',
        'Access-Control-Allow-Credentials' => 'true', // Important pour les cookies/sessions
    ];

    if ($request->isMethod('OPTIONS')) {
        return response()->json(null, 204, $headers);
    }

    $response = $next($request);

    foreach ($headers as $key => $value) {
        $response->headers->set($key, $value);
    }

    return $response;
}

🔒 NIVEAUX DE SÉCURITÉ:

1. TRÈS SÉCURISÉ:
   - Un seul domaine: 'https://votre-domaine.com'
   - Refuse tout le reste

2. SÉCURISÉ (recommandé):
   - Liste blanche de domaines spécifiques
   - Refuse les domaines non listés

3. MODÉRÉ (actuel):
   - '*' accepte tous les domaines
   - Risque de CSRF/attaques cross-origin

4. DÉVELOPPEMENT:
   - localhost + IP locales uniquement
   - Parfait pour le dev local

⚠️  POUR LA PRODUCTION:
   - Utilisez toujours une liste blanche spécifique
   - Activez 'Access-Control-Allow-Credentials' si vous utilisez des sessions
   - Ajoutez des headers de sécurité supplémentaires
*/
