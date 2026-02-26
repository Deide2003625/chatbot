// Exemple de configuration pour le chatbot
// Placez ce code avant le chargement du script chatbot-widget.js

window.chatbotConfig = {
    userId: 2, // ID de l'utilisateur (obligatoire)
    
    // Configuration des couleurs personnalisées
    colors: {
        primary: '#667eea',      // Couleur principale (bouton, header)
        secondary: '#764ba2',    // Couleur secondaire (dégradés)
        userMessage: '#667eea',  // Couleur des messages utilisateur
        botMessage: '#ffffff',   // Couleur de fond des messages du bot
        background: '#f7f7f7',   // Couleur de fond de la zone de messages
        chatWindow: '#ffffff',   // Couleur de fond de la fenêtre de chat
        text: '#ffffff',         // Couleur du texte sur les éléments principaux
        userText: '#ffffff',     // Couleur du texte des messages utilisateur
        botText: '#333333'       // Couleur du texte des messages du bot
    }
};

// Exemple avec un thème sombre
/*
window.chatbotConfig = {
    userId: 2,
    colors: {
        primary: '#1a1a1a',
        secondary: '#4a4a4a',
        userMessage: '#2196F3',
        botMessage: '#2d2d2d',
        background: '#1a1a1a',
        chatWindow: '#2d2d2d',
        text: '#ffffff',
        userText: '#ffffff',
        botText: '#ffffff'
    }
};
*/

// Exemple avec un thème bleu océan
/*
window.chatbotConfig = {
    userId: 2,
    colors: {
        primary: '#0066cc',
        secondary: '#004499',
        userMessage: '#0066cc',
        botMessage: '#f0f8ff',
        background: '#e6f2ff',
        chatWindow: '#ffffff',
        text: '#ffffff',
        userText: '#ffffff',
        botText: '#333333'
    }
};
*/
