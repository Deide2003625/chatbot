// public/js/chatbot-widget.js
(function() {
    // Configuration du widget
    const CHATBOT_URL = "/chatbot/reply";
    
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

    // Créer le bouton du chatbot
    const button = document.createElement("button");
    button.innerText = "💬";
    button.id = "chatbot-toggle";
    button.style = `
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
    `;
    button.onmouseover = () => button.style.transform = "scale(1.1)";
    button.onmouseout = () => button.style.transform = "scale(1)";
    document.body.appendChild(button);

    // Créer la fenêtre de chat
    const chatWindow = document.createElement("div");
    chatWindow.id = "chatbot-window";
    chatWindow.style = `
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
    `;
    document.body.appendChild(chatWindow);

    // Header
    const header = document.createElement("div");
    header.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        padding: 15px;
        font-weight: 600;
        font-size: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    `;
    header.innerHTML = `
        <span>💬 Assistant</span>
        <button id="chatbot-close" style="background:none;border:none;color:${colors.text};font-size:20px;cursor:pointer;">✕</button>
    `;
    chatWindow.appendChild(header);

    // Messages area
    const messages = document.createElement("div");
    messages.id = "chatbot-messages";
    messages.style = `
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background: ${colors.background};
    `;
    chatWindow.appendChild(messages);

    // Message de bienvenue
    const welcomeMsg = document.createElement("div");
    welcomeMsg.innerHTML = `
        <div style="text-align:left; margin:5px 0; padding:10px 15px; background:${colors.botMessage}; border-radius:15px 15px 15px 5px; max-width:80%; box-shadow:0 2px 5px rgba(0,0,0,0.05); color:${colors.botText};">
            👋 Bonjour ! Comment puis-je vous aider ?
        </div>
    `;
    messages.appendChild(welcomeMsg);

    // Input container
    const inputContainer = document.createElement("div");
    inputContainer.style = `display:flex; border-top:1px solid #e0e0e0; background:${colors.chatWindow}; padding:10px;`;
    
    const input = document.createElement("input");
    input.type = "text";
    input.id = "chatbot-input";
    input.placeholder = "Tapez votre message...";
    input.style = `
        flex: 1;
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 25px;
        outline: none;
        font-size: 14px;
        margin-right: 8px;
    `;
    
    const send = document.createElement("button");
    send.id = "chatbot-send";
    send.innerHTML = "➤";
    send.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: transform 0.2s;
    `;
    send.onmouseover = () => send.style.transform = "scale(1.1)";
    send.onmouseout = () => send.style.transform = "scale(1)";
    
    inputContainer.appendChild(input);
    inputContainer.appendChild(send);
    chatWindow.appendChild(inputContainer);

    // Créer le panneau de paramètres
    const settingsPanel = document.createElement("div");
    settingsPanel.id = "chatbot-settings-panel";
    settingsPanel.style = `
        position: fixed;
        bottom: 90px;
        right: 380px;
        width: 300px;
        background: ${colors.chatWindow};
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        display: none;
        flex-direction: column;
        overflow: hidden;
        z-index: 9999;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    `;
    
    // Header du panneau de paramètres
    const settingsHeader = document.createElement("div");
    settingsHeader.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        padding: 15px;
        font-weight: 600;
        font-size: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    `;
    settingsHeader.innerHTML = `
        <span>⚙️ Personnalisation</span>
        <button id="settings-close" style="background:none;border:none;color:${colors.text};font-size:20px;cursor:pointer;">✕</button>
    `;
    settingsPanel.appendChild(settingsHeader);
    
    // Contenu des paramètres
    const settingsContent = document.createElement("div");
    settingsContent.style = `
        padding: 20px;
        max-height: 400px;
        overflow-y: auto;
        background: ${colors.background};
    `;
    
    // Créer les champs de couleur
    const colorFields = [
        { key: 'primary', label: 'Couleur principale' },
        { key: 'secondary', label: 'Couleur secondaire' },
        { key: 'userMessage', label: 'Messages utilisateur' },
        { key: 'botMessage', label: 'Messages du bot' },
        { key: 'background', label: 'Arrière-plan' },
        { key: 'chatWindow', label: 'Fenêtre de chat' },
        { key: 'text', label: 'Texte principal' },
        { key: 'userText', label: 'Texte utilisateur' },
        { key: 'botText', label: 'Texte du bot' }
    ];
    
    colorFields.forEach(field => {
        const fieldContainer = document.createElement("div");
        fieldContainer.style = `
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        `;
        
        const label = document.createElement("label");
        label.textContent = field.label;
        label.style = `
            font-size: 14px;
            color: ${colors.botText};
            flex: 1;
        `;
        
        const colorInput = document.createElement("input");
        colorInput.type = "color";
        colorInput.value = colors[field.key];
        colorInput.id = `color-${field.key}`;
        colorInput.style = `
            width: 50px;
            height: 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        `;
        
        fieldContainer.appendChild(label);
        fieldContainer.appendChild(colorInput);
        settingsContent.appendChild(fieldContainer);
    });
    
    // Boutons de sauvegarde
    const buttonContainer = document.createElement("div");
    buttonContainer.style = `
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #e0e0e0;
    `;
    
    const saveButton = document.createElement("button");
    saveButton.textContent = "Sauvegarder";
    saveButton.style = `
        flex: 1;
        padding: 10px;
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    `;
    
    const resetButton = document.createElement("button");
    resetButton.textContent = "Réinitialiser";
    resetButton.style = `
        flex: 1;
        padding: 10px;
        background: #e0e0e0;
        color: #333;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    `;
    
    buttonContainer.appendChild(saveButton);
    buttonContainer.appendChild(resetButton);
    settingsContent.appendChild(buttonContainer);
    
    settingsPanel.appendChild(settingsContent);
    document.body.appendChild(settingsPanel);

    // Toggle chat window
    button.addEventListener("click", () => {
        const isVisible = chatWindow.style.display === "flex";
        chatWindow.style.display = isVisible ? "none" : "flex";
        if (!isVisible) {
            input.focus();
        }
    });

    // Close button
    header.querySelector("#chatbot-close").addEventListener("click", () => {
        chatWindow.style.display = "none";
    });

    // Settings button
    header.querySelector("#chatbot-settings").addEventListener("click", () => {
        const isVisible = settingsPanel.style.display === "flex";
        settingsPanel.style.display = isVisible ? "none" : "flex";
    });

    // Settings close button
    settingsHeader.querySelector("#settings-close").addEventListener("click", () => {
        settingsPanel.style.display = "none";
    });

    // Fonction pour appliquer les couleurs en temps réel
    function applyColors(newColors) {
        // Mettre à jour l'objet colors
        Object.assign(colors, newColors);
        
        // Appliquer les styles aux éléments principaux
        button.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        button.style.color = colors.text;
        
        header.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        header.style.color = colors.text;
        header.querySelector("#chatbot-settings").style.color = colors.text;
        header.querySelector("#chatbot-close").style.color = colors.text;
        
        settingsHeader.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        settingsHeader.style.color = colors.text;
        settingsHeader.querySelector("#settings-close").style.color = colors.text;
        
        chatWindow.style.background = colors.chatWindow;
        messages.style.background = colors.background;
        inputContainer.style.background = colors.chatWindow;
        send.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        send.style.color = colors.text;
        
        settingsPanel.style.background = colors.chatWindow;
        settingsContent.style.background = colors.background;
        saveButton.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        saveButton.style.color = colors.text;
        
        // Mettre à jour les labels
        settingsContent.querySelectorAll('label').forEach((label, index) => {
            label.style.color = colors.botText;
        });
    }

    // Écouteurs pour les changements de couleur en temps réel
    colorFields.forEach(field => {
        const input = document.getElementById(`color-${field.key}`);
        input.addEventListener('input', (e) => {
            const newColors = {};
            newColors[field.key] = e.target.value;
            applyColors(newColors);
        });
    });

    // Sauvegarder les préférences
    saveButton.addEventListener('click', () => {
        const savedColors = {};
        colorFields.forEach(field => {
            const input = document.getElementById(`color-${field.key}`);
            savedColors[field.key] = input.value;
        });
        
        // Sauvegarder dans localStorage
        localStorage.setItem(`chatbot-colors-${CLIENT_ID}`, JSON.stringify(savedColors));
        
        // Mettre à jour window.chatbotConfig
        if (!window.chatbotConfig) window.chatbotConfig = {};
        window.chatbotConfig.colors = savedColors;
        
        // Afficher une notification de succès
        const successMsg = document.createElement("div");
        successMsg.style = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        `;
        successMsg.textContent = "✅ Thème sauvegardé avec succès !";
        document.body.appendChild(successMsg);
        
        setTimeout(() => {
            successMsg.remove();
        }, 3000);
    });

    // Réinitialiser aux couleurs par défaut
    resetButton.addEventListener('click', () => {
        colorFields.forEach(field => {
            const input = document.getElementById(`color-${field.key}`);
            input.value = defaultColors[field.key];
        });
        
        applyColors(defaultColors);
        
        // Supprimer les préférences sauvegardées
        localStorage.removeItem(`chatbot-colors-${CLIENT_ID}`);
        
        // Afficher une notification de réinitialisation
        const resetMsg = document.createElement("div");
        resetMsg.style = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff9800;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        `;
        resetMsg.textContent = "🔄 Thème réinitialisé aux valeurs par défaut";
        document.body.appendChild(resetMsg);
        
        setTimeout(() => {
            resetMsg.remove();
        }, 3000);
    });

    // Charger les préférences sauvegardées au démarrage
    const savedColors = localStorage.getItem(`chatbot-colors-${CLIENT_ID}`);
    if (savedColors) {
        try {
            const parsedColors = JSON.parse(savedColors);
            colorFields.forEach(field => {
                const input = document.getElementById(`color-${field.key}`);
                if (parsedColors[field.key]) {
                    input.value = parsedColors[field.key];
                }
            });
            applyColors(parsedColors);
        } catch (e) {
            console.error('Erreur lors du chargement des préférences:', e);
        }
    }

    // Handle send message
    async function sendMessage() {
        const query = input.value.trim();
        if (!query) return;

        // Afficher le message de l'utilisateur
        const userMsg = document.createElement("div");
        userMsg.style = "text-align:right; margin:10px 0;";
        userMsg.innerHTML = `
            <div style="display:inline-block; padding:10px 15px; background:linear-gradient(135deg, ${colors.userMessage} 0%, ${colors.secondary} 100%); color:${colors.userText}; border-radius:15px 15px 5px 15px; max-width:80%; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                ${escapeHtml(query)}
            </div>
        `;
        messages.appendChild(userMsg);
        input.value = "";
        messages.scrollTop = messages.scrollHeight;

        // Afficher un indicateur de chargement
        const loadingMsg = document.createElement("div");
        loadingMsg.id = "loading-indicator";
        loadingMsg.style = "text-align:left; margin:10px 0;";
        loadingMsg.innerHTML = `
            <div style="display:inline-block; padding:10px 15px; background:${colors.botMessage}; border-radius:15px 15px 15px 5px; box-shadow:0 2px 5px rgba(0,0,0,0.05); color:${colors.botText};">
                <span style="display:inline-block; animation:blink 1.4s infinite;">●</span>
                <span style="display:inline-block; animation:blink 1.4s infinite 0.2s;">●</span>
                <span style="display:inline-block; animation:blink 1.4s infinite 0.4s;">●</span>
            </div>
        `;
        messages.appendChild(loadingMsg);
        messages.scrollTop = messages.scrollHeight;

        // Ajouter l'animation
        if (!document.getElementById('chatbot-styles')) {
            const style = document.createElement('style');
            style.id = 'chatbot-styles';
            style.textContent = `
                @keyframes blink {
                    0%, 60%, 100% { opacity: 0.3; }
                    30% { opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }

        
        try {
            const res = await fetch(CHATBOT_URL, {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    user_id: CLIENT_ID, 
                    query: query 
                })
            });

            loadingMsg.remove();

            if (!res.ok) {
                throw new Error(`Erreur HTTP: ${res.status}`);
            }

            const data = await res.json();

            // Afficher la réponse
            const botMsg = document.createElement("div");
            botMsg.style = "text-align:left; margin:10px 0;";
            botMsg.innerHTML = `
                <div style="display:inline-block; padding:10px 15px; background:${colors.botMessage}; border-radius:15px 15px 15px 5px; max-width:80%; box-shadow:0 2px 5px rgba(0,0,0,0.05); color:${colors.botText};">
                    ${escapeHtml(data.answer || "Désolé, je n'ai pas trouvé de réponse.")}
                   
                </div>
            `;
            messages.appendChild(botMsg);
            messages.scrollTop = messages.scrollHeight;

        } catch (err) {
            console.error("Erreur chatbot:", err);
            loadingMsg.remove();
            
            const errorMsg = document.createElement("div");
            errorMsg.style = "text-align:left; margin:10px 0;";
            errorMsg.innerHTML = `
                <div style="display:inline-block; padding:10px 15px; background:#fee; color:#c33; border-radius:15px 15px 15px 5px; max-width:80%; border:1px solid #fcc;">
                    Une erreur s'est produite. Veuillez réessayer.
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

    // Fonction de sécurité XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
})();