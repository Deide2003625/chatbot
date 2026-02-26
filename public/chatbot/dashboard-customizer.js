// public/js/dashboard-customizer.js
// Composant de personnalisation du chatbot pour le dashboard client

console.log('🎨 Dashboard Customizer: Début du chargement...');

(function() {
    console.log('🎨 Dashboard Customizer: Initialisation démarrée');
    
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
    let colors = { ...defaultColors, ...window.chatbotConfig?.colors };
    
    // Récupérer l'ID utilisateur depuis window.chatbotConfig
    const CLIENT_ID = window.chatbotConfig?.userId;

    console.log('🎨 Dashboard Customizer: CLIENT_ID =', CLIENT_ID);

    if (!CLIENT_ID) {
        console.error('❌ Dashboard Customizer: ID utilisateur manquant.');
        return;
    }

    console.log('✅ Dashboard Customizer: ID utilisateur trouvé:', CLIENT_ID);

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

    // Créer le conteneur principal du customizer
    const customizerContainer = document.createElement("div");
    customizerContainer.id = "chatbot-customizer";
    customizerContainer.style = `
        display: flex;
        gap: 20px;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    `;

    // Créer la section des paramètres
    const settingsSection = document.createElement("div");
    settingsSection.style = `
        flex: 1;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    `;

    const settingsHeader = document.createElement("div");
    settingsHeader.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        padding: 20px;
        font-weight: 600;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    `;
    settingsHeader.innerHTML = `⚙️ Personnalisation du Chatbot`;

    const settingsContent = document.createElement("div");
    settingsContent.style = `
        padding: 20px;
        max-height: 600px;
        overflow-y: auto;
    `;

    // Créer les champs de couleur
    const colorFields = [
        { key: 'primary', label: 'Couleur principale', description: 'Bouton flottant et en-tête' },
        { key: 'secondary', label: 'Couleur secondaire', description: 'Dégradés et accents' },
        { key: 'userMessage', label: 'Messages utilisateur', description: 'Fond des messages envoyés' },
        { key: 'botMessage', label: 'Messages du bot', description: 'Fond des messages reçus' },
        { key: 'background', label: 'Arrière-plan', description: 'Zone des messages' },
        { key: 'chatWindow', label: 'Fenêtre de chat', description: 'Fond général du chatbot' },
        { key: 'text', label: 'Texte principal', description: 'Texte sur éléments foncés' },
        { key: 'userText', label: 'Texte utilisateur', description: 'Texte des messages utilisateur' },
        { key: 'botText', label: 'Texte du bot', description: 'Texte des messages du bot' }
    ];

    colorFields.forEach(field => {
        const fieldContainer = document.createElement("div");
        fieldContainer.style = `
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #f9f9f9;
        `;
        
        const fieldHeader = document.createElement("div");
        fieldHeader.style = `
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 5px;
        `;
        
        const label = document.createElement("label");
        label.textContent = field.label;
        label.style = `
            font-size: 16px;
            font-weight: 600;
            color: #333;
            cursor: pointer;
        `;
        
        const colorInput = document.createElement("input");
        colorInput.type = "color";
        colorInput.value = colors[field.key];
        colorInput.id = `color-${field.key}`;
        colorInput.style = `
            width: 60px;
            height: 40px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        `;
        
        fieldHeader.appendChild(label);
        fieldHeader.appendChild(colorInput);
        
        const description = document.createElement("div");
        description.textContent = field.description;
        description.style = `
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        `;
        
        fieldContainer.appendChild(fieldHeader);
        fieldContainer.appendChild(description);
        settingsContent.appendChild(fieldContainer);
    });

    // Boutons d'action
    const actionContainer = document.createElement("div");
    actionContainer.style = `
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 2px solid #e0e0e0;
    `;
    
    const saveButton = document.createElement("button");
    saveButton.textContent = "💾 Sauvegarder le thème";
    saveButton.style = `
        flex: 1;
        padding: 15px;
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        transition: transform 0.2s;
    `;
    saveButton.onmouseover = () => saveButton.style.transform = "scale(1.02)";
    saveButton.onmouseout = () => saveButton.style.transform = "scale(1)";
    
    const resetButton = document.createElement("button");
    resetButton.textContent = "🔄 Réinitialiser";
    resetButton.style = `
        padding: 15px 25px;
        background: #f0f0f0;
        color: #333;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        transition: transform 0.2s;
    `;
    resetButton.onmouseover = () => resetButton.style.transform = "scale(1.02)";
    resetButton.onmouseout = () => resetButton.style.transform = "scale(1)";
    
    actionContainer.appendChild(saveButton);
    actionContainer.appendChild(resetButton);
    settingsContent.appendChild(actionContainer);

    settingsSection.appendChild(settingsHeader);
    settingsSection.appendChild(settingsContent);

    // Créer la section d'aperçu
    const previewSection = document.createElement("div");
    previewSection.style = `
        width: 400px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    `;

    const previewHeader = document.createElement("div");
    previewHeader.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        padding: 20px;
        font-weight: 600;
        font-size: 18px;
        text-align: center;
    `;
    previewHeader.innerHTML = `👁️ Aperçu en temps réel`;

    const previewContent = document.createElement("div");
    previewContent.style = `
        padding: 20px;
        height: 600px;
        position: relative;
        background: #f5f5f5;
    `;

    // Créer l'aperçu du chatbot
    const previewChatbot = document.createElement("div");
    previewChatbot.id = "preview-chatbot";
    previewChatbot.style = `
        position: relative;
        width: 100%;
        height: 100%;
    `;

    // Bouton flottant d'aperçu
    const previewButton = document.createElement("button");
    previewButton.innerText = "💬";
    previewButton.style = `
        position: absolute;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        border: none;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        font-size: 20px;
        z-index: 10;
        transition: transform 0.3s ease;
    `;
    previewButton.onmouseover = () => previewButton.style.transform = "scale(1.1)";
    previewButton.onmouseout = () => previewButton.style.transform = "scale(1)";

    // Fenêtre de chat d'aperçu
    const previewWindow = document.createElement("div");
    previewWindow.id = "preview-window";
    previewWindow.style = `
        position: absolute;
        bottom: 80px;
        right: 0;
        width: 100%;
        height: calc(100% - 80px);
        background: ${colors.chatWindow};
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        display: none;
        flex-direction: column;
        overflow: hidden;
    `;

    // Header d'aperçu
    const previewChatHeader = document.createElement("div");
    previewChatHeader.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        padding: 15px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    `;
    previewChatHeader.innerHTML = `
        <span>💬 Assistant</span>
        <button id="preview-close" style="background:none;border:none;color:${colors.text};font-size:16px;cursor:pointer;">✕</button>
    `;

    // Messages d'aperçu
    const previewMessages = document.createElement("div");
    previewMessages.style = `
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background: ${colors.background};
    `;

    // Messages d'exemple
    const exampleMessages = [
        { type: 'bot', text: '👋 Bonjour ! Comment puis-je vous aider ?' },
        { type: 'user', text: 'Bonjour, j\'ai besoin d\'aide' },
        { type: 'bot', text: 'Je suis là pour vous aider. Dites-moi en plus sur votre demande.' }
    ];

    exampleMessages.forEach(msg => {
        const msgDiv = document.createElement("div");
        msgDiv.style = msg.type === 'user' ? 
            "text-align:right; margin:10px 0;" : 
            "text-align:left; margin:10px 0;";
        
        const msgContent = document.createElement("div");
        msgContent.style = `
            display:inline-block; 
            padding:10px 15px; 
            background:${msg.type === 'user' ? colors.userMessage : colors.botMessage}; 
            color:${msg.type === 'user' ? colors.userText : colors.botText}; 
            border-radius:${msg.type === 'user' ? '15px 15px 5px 15px' : '15px 15px 15px 5px'}; 
            max-width:80%; 
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
            font-size: 13px;
        `;
        msgContent.textContent = msg.text;
        
        msgDiv.appendChild(msgContent);
        previewMessages.appendChild(msgDiv);
    });

    // Input d'aperçu
    const previewInputContainer = document.createElement("div");
    previewInputContainer.style = `display:flex; border-top:1px solid #e0e0e0; background:${colors.chatWindow}; padding:10px;`;
    
    const previewInput = document.createElement("input");
    previewInput.type = "text";
    previewInput.placeholder = "Tapez votre message...";
    previewInput.style = `
        flex: 1;
        padding: 10px;
        border: 1px solid #e0e0e0;
        border-radius: 20px;
        outline: none;
        font-size: 13px;
        margin-right: 8px;
    `;
    
    const previewSend = document.createElement("button");
    previewSend.innerHTML = "➤";
    previewSend.style = `
        background: linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%);
        color: ${colors.text};
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 14px;
    `;
    
    previewInputContainer.appendChild(previewInput);
    previewInputContainer.appendChild(previewSend);

    previewWindow.appendChild(previewChatHeader);
    previewWindow.appendChild(previewMessages);
    previewWindow.appendChild(previewInputContainer);

    previewChatbot.appendChild(previewButton);
    previewChatbot.appendChild(previewWindow);

    previewContent.appendChild(previewChatbot);
    previewSection.appendChild(previewHeader);
    previewSection.appendChild(previewContent);

    // Assembler le conteneur principal
    customizerContainer.appendChild(settingsSection);
    customizerContainer.appendChild(previewSection);

    // Fonction pour appliquer les couleurs en temps réel
    function applyColors(newColors) {
        Object.assign(colors, newColors);
        
        // Appliquer aux éléments de paramètres
        settingsHeader.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        saveButton.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        
        // Appliquer à l'aperçu
        previewButton.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        previewButton.style.color = colors.text;
        previewChatHeader.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        previewChatHeader.style.color = colors.text;
        previewChatHeader.querySelector("#preview-close").style.color = colors.text;
        previewWindow.style.background = colors.chatWindow;
        previewMessages.style.background = colors.background;
        previewInputContainer.style.background = colors.chatWindow;
        previewSend.style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary} 100%)`;
        previewSend.style.color = colors.text;
        
        // Mettre à jour les messages d'aperçu
        const msgElements = previewMessages.querySelectorAll('div > div');
        msgElements.forEach((msgContent, index) => {
            const msgType = exampleMessages[index].type;
            msgContent.style.background = msgType === 'user' ? colors.userMessage : colors.botMessage;
            msgContent.style.color = msgType === 'user' ? colors.userText : colors.botText;
        });

        // 🔄 SYNCHRONISATION AVEC LE CHATBOT PUBLIC 🔄
        // Envoyer les nouvelles couleurs au chatbot public via localStorage
        localStorage.setItem(`chatbot-live-colors-${CLIENT_ID}`, JSON.stringify(colors));
        
        // Créer un événement personnalisé pour notifier le chatbot public
        const colorUpdateEvent = new CustomEvent('chatbotColorUpdate', {
            detail: { colors: colors, userId: CLIENT_ID }
        });
        window.dispatchEvent(colorUpdateEvent);
        
        // Si le chatbot public est chargé dans une iframe ou une autre fenêtre
        try {
            // Essayer de communiquer avec le chatbot public via postMessage
            if (window.parent !== window) {
                window.parent.postMessage({
                    type: 'chatbotColorUpdate',
                    colors: colors,
                    userId: CLIENT_ID
                }, '*');
            }
            
            // Notifier toutes les fenêtres ouvertes du même domaine
            windows.forEach(w => {
                if (w !== window && !w.closed) {
                    w.postMessage({
                        type: 'chatbotColorUpdate',
                        colors: colors,
                        userId: CLIENT_ID
                    }, '*');
                }
            });
        } catch (e) {
            console.log('Communication inter-fenêtres non disponible:', e);
        }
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

    // Toggle aperçu
    previewButton.addEventListener("click", () => {
        const isVisible = previewWindow.style.display === "flex";
        previewWindow.style.display = isVisible ? "none" : "flex";
        if (!isVisible) {
            previewInput.focus();
        }
    });

    previewChatHeader.querySelector("#preview-close").addEventListener("click", () => {
        previewWindow.style.display = "none";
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
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 600;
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
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 600;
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

    // Ajouter le customizer à la page
    console.log('🎨 Dashboard Customizer: Recherche du conteneur...');
    const targetElement = document.getElementById('chatbot-customizer-container');
    
    if (targetElement) {
        console.log('✅ Dashboard Customizer: Conteneur trouvé, ajout du customizer');
        targetElement.appendChild(customizerContainer);
    } else {
        console.log('⚠️ Dashboard Customizer: Conteneur non trouvé, ajout au body');
        document.body.appendChild(customizerContainer);
    }

    console.log('🎨 Dashboard Customizer: Initialisation terminée avec succès !');
})();
