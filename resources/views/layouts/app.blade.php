<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Platform</title>
    <style>
        /* CSS de base pour éviter l'erreur Vite */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 4rem;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 1.25rem;
            color: #2563eb;
            text-decoration: none;
        }
        
        .navbar-brand:hover {
            color: #1d4ed8;
        }
        
        .navbar-brand svg {
            width: 1.5rem;
            height: 1.5rem;
            margin-right: 0.5rem;
        }
        
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .navbar-username {
            color: #374151;
            font-weight: 500;
        }
        
        .logout-btn {
            background: #dc2626;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 0.25rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.15s;
        }
        
        .logout-btn:hover {
            background: #b91c1c;
        }
        
        main {
            flex: 1;
        }
        
        footer {
            background: white;
            padding: 1rem;
            text-align: center;
            color: #6b7280;
            font-size: 0.875rem;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-content">
                <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('client.dashboard') }}" class="navbar-brand">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 16V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8m0 0l4-4m0 0l4 4m4-4l4 4" />
                    </svg>
                    Chatbot Platform
                </a>

                <div class="navbar-user">
                    <span class="navbar-username">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} Chatbot Platform. Tous droits réservés.
    </footer>
</body>
</html>
