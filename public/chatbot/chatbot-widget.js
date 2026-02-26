// public/chatbot/chatbot-widget.js - Version corrigée pour cross-domain
(function() {
    // ⚠️ IMPORTANT : Utilisez l'URL COMPLÈTE du serveur chatbot
    // Changez cette URL selon votre environnement :
    // - Développement : http://127.0.0.1:8000/chatbot/reply
    // - Production : https://votre-domaine-chatbot.com/chatbot/reply
    const CHATBOT_URL = "http://127.0.0.1:8000/chatbot/reply";
    
    // Configuration des couleurs par défaut
    const defaultColors = {
        primary: '#667eea',
        secondary: '#764ba2',
        userMessage: '#667eea',
        botMessage: '#ffffff',
        background: '#f7f7f7',
        chatWindow: '#ffffff',
        text: '#ffffff',
        userText: '#ffffff',
        botText: '#333333'
    };
    
    // Fusionner les couleurs personnalisées avec les défauts
    const colors = { ...defaultColors, ...window.chatbotConfig?.colors };
    
    // Fonction pour valider et appliquer les couleurs
    function validateColor(color) {
        const s = new Option().style;
        s.color = color;
        return s.color !== '';
    }
    
    // Valider les couleurs personnalisées
    Object.keys(colors).forEach(key => {
        if (!validateColor(colors[key])) {
            console.warn(`Couleur invalide pour ${key}: ${colors[key]}, utilisation de la couleur par défaut`);
            colors[key] = defaultColors[key];
        }
    });
    
    // Récupérer l'ID utilisateur depuis window.chatbotConfig
    const CLIENT_ID = window.chatbotConfig?.userId;

    if (!CLIENT_ID) {
        console.error('Chatbot: ID utilisateur manquant. Assurez-vous de définir window.chatbotConfig avant de charger ce script.');
        console.error('Exemple: window.chatbotConfig = { userId: 2 };');
        return;
    }

    console.log('Chatbot initialisé pour l\'utilisateur:', CLIENT_ID);

    // Récupérer le token CSRF (optionnel pour sites externes)
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // 🎨 Créer les styles CSS dynamiquement
    function createStyles() {
        const styleId = 'chatbot-dynamic-styles';
        let styleEl = document.getElementById(styleId);
        
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = styleId;
            document.head.appendChild(styleEl);
        }
        
        styleEl.textContent = `
            #chatbot-toggle {
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
                color: ${colors.text};
                border: none;
                border-radius: 50%;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                font-size: 24px;
                z-index: 9999;
                transition: transform 0.3s ease;
            }
            
            #chatbot-toggle:hover {
                transform: scale(1.1);
            }
            
            #chatbot-window {
                position: fixed;
                bottom: 90px;
                right: 20px;
                width: 350px;
                height: 500px;
                background: ${colors.chatWindow};
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                display: none;
                flex-direction: column;
                overflow: hidden;
                z-index: 9999;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }
            
            #chatbot-window.visible {
                display: flex;
            }
            
            .chatbot-header {
                background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
                color: ${colors.text};
                padding: 15px;
                font-weight: 600;
                font-size: 16px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            #chatbot-close {
                background: none;
                border: none;
                color: ${colors.text};
                font-size: 20px;
                cursor: pointer;
            }
            
            #chatbot-messages {
                flex: 1;
                padding: 15px;
                overflow-y: auto;
                background: ${colors.background};
            }
            
            .chatbot-input-container {
                display: flex;
                border-top: 1px solid #e0e0e0;
                background: ${colors.chatWindow};
                padding: 10px;
            }
            
            #chatbot-input {
                flex: 1;
                padding: 12px;
                border: 1px solid #e0e0e0;
                border-radius: 25px;
                outline: none;
                font-size: 14px;
                margin-right: 8px;
            }
            
            #chatbot-send {
                background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
                color: ${colors.text};
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 18px;
                transition: transform 0.2s;
            }
            
            #chatbot-send:hover {
                transform: scale(1.1);
            }
            
            .message-container {
                margin: 10px 0;
            }
            
            .message-container.user {
                text-align: right;
            }
            
            .message-container.bot {
                text-align: left;
            }
            
            .message-bubble {
                display: inline-block;
                padding: 10px 15px;
                border-radius: 15px;
                max-width: 80%;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            
            .message-bubble.user {
                background: linear-gradient(135deg, ${colors.userMessage} 0%, ${colors.secondary} 100%);
                color: ${colors.userText};
                border-radius: 15px 15px 5px 15px;
            }
            
            .message-bubble.bot {
                background: ${colors.botMessage};
                color: ${colors.botText};
                border-radius: 15px 15px 15px 5px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            
            .message-bubble.error {
                background: #fee;
                color: #c33;
                border: 1px solid #fcc;
            }
            
            .loading-dots {
                display: inline-block;
            }
            
            .loading-dots span {
                display: inline-block;
                animation: blink 1.4s infinite;
            }
            
            .loading-dots span:nth-child(2) {
                animation-delay: 0.2s;
            }
            
            .loading-dots span:nth-child(3) {
                animation-delay: 0.4s;
            }
            
            @keyframes blink {
                0%, 60%, 100% { opacity: 0.3; }
                30% { opacity: 1; }
            }
            
            .loading-dots {
                display: inline-block;
                margin: 4px 0;
            }
        `;
    }
    
    // Créer les styles
    createStyles();

    // Créer le bouton du chatbot
    const button = document.createElement("button");
    button.innerText = "💬";
    button.id = "chatbot-toggle";
    document.body.appendChild(button);

    // Créer la fenêtre de chat
    const chatWindow = document.createElement("div");
    chatWindow.id = "chatbot-window";
    document.body.appendChild(chatWindow);

    // Header
    const header = document.createElement("div");
    header.className = "chatbot-header";
    header.innerHTML = `
        <span>💬 Assistant</span>
        <button id="chatbot-close">✕</button>
    `;
    chatWindow.appendChild(header);

    // Messages area
    const messages = document.createElement("div");
    messages.id = "chatbot-messages";
    chatWindow.appendChild(messages);

    // Message de bienvenue
    const welcomeMsg = document.createElement("div");
    welcomeMsg.className = "message-container bot";
    welcomeMsg.innerHTML = `
        <div class="message-bubble bot">
            Salut ! Comment puis-je vous aider aujourd'hui ?
        </div>
    `;
    messages.appendChild(welcomeMsg);

    // Input container
    const inputContainer = document.createElement("div");
    inputContainer.className = "chatbot-input-container";
    
    const input = document.createElement("input");
    input.type = "text";
    input.id = "chatbot-input";
    input.placeholder = "Tapez votre message...";
    
    const send = document.createElement("button");
    send.id = "chatbot-send";
    send.innerHTML = "➤";
    
    inputContainer.appendChild(input);
    inputContainer.appendChild(send);
    chatWindow.appendChild(inputContainer);

    // Toggle chat window
    button.addEventListener("click", () => {
        chatWindow.classList.toggle('visible');
        if (chatWindow.classList.contains('visible')) {
            input.focus();
        }
    });

    // Close button
    header.querySelector("#chatbot-close").addEventListener("click", () => {
        chatWindow.classList.remove('visible');
    });

    // Handle send message
    async function sendMessage() {
        const query = input.value.trim();
        if (!query) return;

        // Afficher le message de l'utilisateur
        const userMsg = document.createElement("div");
        userMsg.className = "message-container user";
        userMsg.innerHTML = `
            <div class="message-bubble user">
                ${escapeHtml(query)}
            </div>
        `;
        messages.appendChild(userMsg);
        input.value = "";
        messages.scrollTop = messages.scrollHeight;

        // Afficher un indicateur de chargement simple
        const loadingMsg = document.createElement("div");
        loadingMsg.id = "loading-indicator";
        loadingMsg.className = "message-container bot";
        loadingMsg.innerHTML = `
            <div class="message-bubble bot">
                <div class="loading-dots">
                    <span>●</span>
                    <span>●</span>
                    <span>●</span>
                </div>
            </div>
        `;
        messages.appendChild(loadingMsg);
        messages.scrollTop = messages.scrollHeight;

        try {
            console.log(' Envoi de la requête au chatbot:', CHATBOT_URL);
            
            const res = await fetch(CHATBOT_URL, {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken || "",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    user_id: CLIENT_ID, 
                    query: query 
                })
            });

            console.log(' Réponse reçue:', res.status);

            loadingMsg.remove();

            if (!res.ok) {
                throw new Error(`Erreur HTTP: ${res.status}`);
            }

            const data = await res.json();
            console.log(' Données reçues:', data);

            // Vérifier si c'est une erreur de crédits
            if (data.status === 'error' && (data.error_code === 'NO_CREDITS' || data.error_code === 'INSUFFICIENT_CREDITS')) {
                const errorMsg = document.createElement("div");
                errorMsg.className = "message-container bot";
                errorMsg.innerHTML = `
                    <div class="message-bubble">
                        ⏳ En attente...
                       
                    </div>
                `;
                messages.appendChild(errorMsg);
                messages.scrollTop = messages.scrollHeight;
                return;
            }

            // Afficher la réponse normale
            const botMsg = document.createElement("div");
            botMsg.className = "message-container bot";
            botMsg.innerHTML = `
                <div class="message-bubble bot">
                    ${escapeHtml(data.answer || "Désolé, je n'ai pas trouvé de réponse.")}
                </div>
            `;
            messages.appendChild(botMsg);
            messages.scrollTop = messages.scrollHeight;

        } catch (err) {
            console.error(" Erreur chatbot:", err);
            loadingMsg.remove();
            
            const errorMsg = document.createElement("div");
            errorMsg.className = "message-container bot";
            errorMsg.innerHTML = `
                <div class="message-bubble error">
                    Une erreur s'est produite. Veuillez réessayer.
                    <br><small>Détails: ${err.message}</small>
                </div>
            `;
            messages.appendChild(errorMsg);
            messages.scrollTop = messages.scrollHeight;
        }
    }

    // Event listeners
    send.addEventListener("click", sendMessage);
    input.addEventListener("keypress", (e) => {
        if (e.key === "Enter") sendMessage();
    });
    
    // Détecter automatiquement quand l'utilisateur a fini de taper
    let typingTimer;
    input.addEventListener("input", (e) => {
        clearTimeout(typingTimer);
        const query = e.target.value.trim();
        
        // Si l'utilisateur arrête de taper pendant 1.5 secondes, envoyer automatiquement
        if (query && query.length > 3) {
            typingTimer = setTimeout(() => {
                sendMessage();
            }, 1500);
        }
    });
    
    // Si l'utilisateur ajoute un point d'interrogation, répondre immédiatement
    input.addEventListener("input", (e) => {
        const query = e.target.value.trim();
        
        if (query.includes('?') || query.includes('¿') || query.includes('？')) {
            clearTimeout(typingTimer);
            setTimeout(() => {
                if (e.target.value.trim().includes('?') || 
                    e.target.value.trim().includes('¿') || 
                    e.target.value.trim().includes('？')) {
                    sendMessage();
                }
            }, 500);
        }
    });

    // Fonction de sécurité XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    //  SYSTÈME DE SYNCHRONISATION AVEC LE DASHBOARD 
    
    // Fonction pour mettre à jour les couleurs depuis le dashboard
    function updateColorsFromDashboard(newColors) {
        console.log(' Chatbot: Mise à jour des couleurs reçues:', newColors);
        
        Object.assign(colors, newColors);
        
        // Recréer les styles avec les nouvelles couleurs
        createStyles();
        
        console.log('Chatbot: Mise à jour terminée avec succès !');
    }

    // Écouter les mises à jour de couleurs depuis le dashboard
    window.addEventListener('chatbotColorUpdate', (event) => {
        console.log(' Chatbot: Événement chatbotColorUpdate reçu:', event.detail);
        if (event.detail && event.detail.userId === CLIENT_ID) {
            console.log(' Chatbot: ID utilisateur correspondant, mise à jour...');
            updateColorsFromDashboard(event.detail.colors);
        } else {
            console.log(' Chatbot: ID utilisateur ne correspond pas', event.detail?.userId, 'vs', CLIENT_ID);
        }
    });

    // Écouter les messages postMessage pour la synchronisation inter-fenêtres
    window.addEventListener('message', (event) => {
        console.log(' Chatbot: Message postMessage reçu:', event.data);
        if (event.data && event.data.type === 'chatbotColorUpdate' && event.data.userId === CLIENT_ID) {
            console.log(' Chatbot: Message postMessage valide, mise à jour...');
            updateColorsFromDashboard(event.data.colors);
        }
    });

    // Écouter les événements de storage (cross-tab)
    window.addEventListener('storage', (event) => {
        console.log('📡 Chatbot: Événement storage reçu:', event.key);
        if (event.key === `chatbot-live-colors-${CLIENT_ID}` && event.newValue) {
            try {
                const colors = JSON.parse(event.newValue);
                console.log(' Chatbot: Storage event valide, mise à jour...');
                updateColorsFromDashboard(colors);
            } catch (e) {
                console.error(' Chatbot: Erreur parsing storage event:', e);
            }
        }
    });

    // Vérifier régulièrement le localStorage pour les mises à jour (backup)
    console.log(' Chatbot: Démarrage de la vérification localStorage...');
    const localStorageInterval = setInterval(() => {
        const liveColors = localStorage.getItem(`chatbot-live-colors-${CLIENT_ID}`);
        if (liveColors) {
            try {
                const parsedColors = JSON.parse(liveColors);
                console.log(' Chatbot: Vérification localStorage - couleurs trouvées');
                updateColorsFromDashboard(parsedColors);
            } catch (e) {
                console.error(' Chatbot: Erreur lecture localStorage:', e);
            }
        }
    }, 2000); // Vérifier toutes les 2 secondes

    // Charger les couleurs live au démarrage
    console.log(' Chatbot: Vérification initiale des couleurs live...');
    
    //  PRIORITÉ : Charger les couleurs sauvegardées permanentes 🔄
    const savedColors = localStorage.getItem(`chatbot-colors-${CLIENT_ID}`);
    if (savedColors) {
        try {
            const parsedColors = JSON.parse(savedColors);
            console.log(' Chatbot: Couleurs sauvegardées permanentes trouvées:', parsedColors);
            updateColorsFromDashboard(parsedColors);
        } catch (e) {
            console.error(' Chatbot: Erreur chargement couleurs sauvegardées:', e);
        }
    } else {
        // Si pas de couleurs sauvegardées, essayer les couleurs live
        const initialLiveColors = localStorage.getItem(`chatbot-live-colors-${CLIENT_ID}`);
        if (initialLiveColors) {
            try {
                const parsedColors = JSON.parse(initialLiveColors);
                console.log(' Chatbot: Couleurs live initiales trouvées:', parsedColors);
                updateColorsFromDashboard(parsedColors);
            } catch (e) {
                console.error(' Chatbot: Erreur chargement initial couleurs live:', e);
            }
        } else {
            console.log(' Chatbot: Aucune couleur personnalisée trouvée, utilisation des couleurs par défaut');
        }
    }

    // Nettoyer l'intervalle quand la page se ferme
    window.addEventListener('beforeunload', () => {
        if (localStorageInterval) {
            clearInterval(localStorageInterval);
            console.log(' Chatbot: Nettoyage de l\'intervalle localStorage');
        }
    });
})();