// Version simplifiée pour debugging
console.log('🚀 Simple Customizer: Chargement...');

(function() {
    console.log('🚀 Simple Customizer: Initialisation');
    
    // Vérifier que le conteneur existe
    const container = document.getElementById('chatbot-customizer-container');
    console.log('🚀 Container trouvé:', container);
    
    if (!container) {
        console.error('❌ Container non trouvé !');
        return;
    }
    
    // Créer un contenu de test simple
    container.innerHTML = `
        <div style="padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h2 style="color: #333; margin-bottom: 20px;">⚙️ Personnalisation du Chatbot</h2>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Section Paramètres -->
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
                    <h3 style="color: #666; margin-bottom: 15px;">Paramètres de couleur</h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Couleur principale</label>
                        <input type="color" id="color-primary" value="#667eea" style="width: 100%; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Couleur secondaire</label>
                        <input type="color" id="color-secondary" value="#764ba2" style="width: 100%; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Messages utilisateur</label>
                        <input type="color" id="color-userMessage" value="#667eea" style="width: 100%; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Messages du bot</label>
                        <input type="color" id="color-botMessage" value="#ffffff" style="width: 100%; height: 40px; border: none; border-radius: 5px; cursor: pointer;">
                    </div>
                    
                    <button id="save-btn" style="width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 10px;">
                        💾 Sauvegarder
                    </button>
                </div>
                
                <!-- Section Aperçu -->
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
                    <h3 style="color: #666; margin-bottom: 15px;">Aperçu en temps réel</h3>
                    
                    <div style="background: white; border-radius: 10px; padding: 15px; height: 300px; position: relative;">
                        <!-- Mini chatbot -->
                        <div style="position: absolute; bottom: 10px; right: 10px; width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 16px; cursor: pointer;">
                            💬
                        </div>
                        
                        <div style="position: absolute; bottom: 60px; right: 0; width: 100%; height: 200px; background: white; border-radius: 10px; border: 1px solid #e0e0e0; padding: 10px; display: none;">
                            <div style="background: #f7f7f7; padding: 8px; border-radius: 5px; margin-bottom: 10px; font-size: 12px;">
                                👋 Bonjour ! Comment puis-je vous aider ?
                            </div>
                            <div style="background: #667eea; color: white; padding: 8px; border-radius: 5px; margin-bottom: 10px; font-size: 12px; text-align: right;">
                                Bonjour !
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    console.log('✅ Simple Customizer: Contenu ajouté avec succès !');
    
    // 🔄 CHARGEMENT DES COULEURS SAUVEGARDÉES AU DÉMARRAGE 🔄
    function loadSavedColors() {
        console.log('🔄 Chargement des couleurs sauvegardées...');
        const userId = window.chatbotConfig?.userId || 2;
        const savedColors = localStorage.getItem(`chatbot-colors-${userId}`);
        
        if (savedColors) {
            try {
                const colors = JSON.parse(savedColors);
                console.log('✅ Couleurs sauvegardées trouvées:', colors);
                
                // Appliquer les couleurs aux inputs
                if (colors.primary) {
                    document.getElementById('color-primary').value = colors.primary;
                    document.querySelector('[style*="background: linear-gradient"]').style.background = `linear-gradient(135deg, ${colors.primary} 0%, ${colors.secondary || '#764ba2'} 100%)`;
                    document.getElementById('save-btn').style.background = colors.primary;
                }
                if (colors.secondary) {
                    document.getElementById('color-secondary').value = colors.secondary;
                    // Mettre à jour le dégradé avec les deux couleurs
                    const primary = colors.primary || document.getElementById('color-primary').value;
                    document.querySelector('[style*="background: linear-gradient"]').style.background = `linear-gradient(135deg, ${primary} 0%, ${colors.secondary} 100%)`;
                }
                if (colors.userMessage) {
                    document.getElementById('color-userMessage').value = colors.userMessage;
                    document.querySelectorAll('div[style*="text-align: right"] > div').forEach(el => {
                        el.style.background = colors.userMessage;
                    });
                }
                if (colors.botMessage) {
                    document.getElementById('color-botMessage').value = colors.botMessage;
                    document.querySelectorAll('div:not([style*="text-align: right"]) > div').forEach(el => {
                        if (el.textContent.includes('Bonjour !')) {
                            el.style.background = colors.botMessage;
                        }
                    });
                }
                
                console.log('✅ Couleurs appliquées avec succès');
                
                // Synchroniser immédiatement avec le chatbot public
                syncColorsToPublicChatbot(colors);
                
                return true;
            } catch (e) {
                console.error('❌ Erreur lors du chargement des couleurs:', e);
                return false;
            }
        } else {
            console.log('ℹ️ Aucune couleur sauvegardée trouvée');
            return false;
        }
    }
    
    // Charger les couleurs au démarrage
    const colorsLoaded = loadSavedColors();
    if (!colorsLoaded) {
        console.log('🎨 Utilisation des couleurs par défaut');
    }
    
    // Ajouter les événements
    document.getElementById('color-primary').addEventListener('input', function(e) {
        console.log('🎨 Changement couleur principale:', e.target.value);
        document.querySelector('[style*="background: linear-gradient"]').style.background = `linear-gradient(135deg, ${e.target.value} 0%, #764ba2 100%)`;
        document.getElementById('save-btn').style.background = e.target.value;
        
        // 🔄 SYNCHRONISATION AVEC LE CHATBOT PUBLIC 🔄
        syncColorsToPublicChatbot({
            primary: e.target.value,
            secondary: document.getElementById('color-secondary').value,
            userMessage: document.getElementById('color-userMessage').value,
            botMessage: document.getElementById('color-botMessage').value
        });
        
        // 💾 SAUVEGARDE AUTOMATIQUE APRÈS CHAQUE CHANGEMENT 💾
        autoSaveColors();
    });
    
    document.getElementById('color-secondary').addEventListener('input', function(e) {
        console.log('🎨 Changement couleur secondaire:', e.target.value);
        const primary = document.getElementById('color-primary').value;
        document.querySelector('[style*="background: linear-gradient"]').style.background = `linear-gradient(135deg, ${primary} 0%, ${e.target.value} 100%)`;
        
        // 🔄 SYNCHRONISATION AVEC LE CHATBOT PUBLIC 🔄
        syncColorsToPublicChatbot({
            primary: document.getElementById('color-primary').value,
            secondary: e.target.value,
            userMessage: document.getElementById('color-userMessage').value,
            botMessage: document.getElementById('color-botMessage').value
        });
    });
    
    document.getElementById('color-userMessage').addEventListener('input', function(e) {
        console.log('🎨 Changement couleur message utilisateur:', e.target.value);
        document.querySelectorAll('div[style*="text-align: right"] > div').forEach(el => {
            el.style.background = e.target.value;
        });
        
        // 🔄 SYNCHRONISATION AVEC LE CHATBOT PUBLIC 🔄
        syncColorsToPublicChatbot({
            primary: document.getElementById('color-primary').value,
            secondary: document.getElementById('color-secondary').value,
            userMessage: e.target.value,
            botMessage: document.getElementById('color-botMessage').value
        });
    });
    
    document.getElementById('color-botMessage').addEventListener('input', function(e) {
        console.log('🎨 Changement couleur message bot:', e.target.value);
        document.querySelectorAll('div:not([style*="text-align: right"]) > div').forEach(el => {
            if (el.textContent.includes('Bonjour !')) {
                el.style.background = e.target.value;
            }
        });
        
        // 🔄 SYNCHRONISATION AVEC LE CHATBOT PUBLIC 🔄
        syncColorsToPublicChatbot({
            primary: document.getElementById('color-primary').value,
            secondary: document.getElementById('color-secondary').value,
            userMessage: document.getElementById('color-userMessage').value,
            botMessage: e.target.value
        });
    });
    
    // 🔄 FONCTION DE SYNCHRONISATION 🔄
    function syncColorsToPublicChatbot(colors) {
        console.log('🔄 Synchronisation des couleurs avec le chatbot public:', colors);
        
        // 1. Sauvegarder dans localStorage pour le chatbot public
        const userId = window.chatbotConfig?.userId || 2;
        localStorage.setItem(`chatbot-live-colors-${userId}`, JSON.stringify(colors));
        console.log(`💾 Couleurs sauvegardées dans localStorage pour l'utilisateur ${userId}`);
        
        // 2. Créer un événement personnalisé
        const colorUpdateEvent = new CustomEvent('chatbotColorUpdate', {
            detail: { colors: colors, userId: userId }
        });
        window.dispatchEvent(colorUpdateEvent);
        console.log('📡 Événement personnalisé envoyé');
        
        // 3. Envoyer via postMessage à toutes les fenêtres
        try {
            window.postMessage({
                type: 'chatbotColorUpdate',
                colors: colors,
                userId: userId
            }, '*');
            
            // Notifier les autres fenêtres du même domaine
            if (window.opener) {
                window.opener.postMessage({
                    type: 'chatbotColorUpdate',
                    colors: colors,
                    userId: userId
                }, '*');
            }
            
            console.log('📡 Messages postMessage envoyés');
        } catch (e) {
            console.log('⚠️ Erreur postMessage:', e);
        }
        
        // 4. Forcer une notification directe (pour le chatbot sur la même page)
        setTimeout(() => {
            const event = new StorageEvent('storage', {
                key: `chatbot-live-colors-${userId}`,
                newValue: JSON.stringify(colors),
                oldValue: null
            });
            window.dispatchEvent(event);
            console.log('📡 Événement storage envoyé');
        }, 100);
    }
    
    document.getElementById('save-btn').addEventListener('click', function() {
        console.log('💾 Sauvegarde des couleurs...');
        const colors = {
            primary: document.getElementById('color-primary').value,
            secondary: document.getElementById('color-secondary').value,
            userMessage: document.getElementById('color-userMessage').value,
            botMessage: document.getElementById('color-botMessage').value
        };
        
        const userId = window.chatbotConfig?.userId || 2;
        
        // 💾 SAUVEGARDE PERMANENTE DANS LOCALSTORAGE 💾
        localStorage.setItem(`chatbot-colors-${userId}`, JSON.stringify(colors));
        localStorage.setItem(`chatbot-live-colors-${userId}`, JSON.stringify(colors));
        
        console.log(`💾 Couleurs sauvegardées de manière permanente pour l'utilisateur ${userId}`);
        
        // 🔄 SYNCHRONISATION IMMÉDIATE AVEC LE CHATBOT PUBLIC 🔄
        syncColorsToPublicChatbot(colors);
        
        // Notification visuelle
        this.textContent = '✅ Sauvegardé !';
        this.style.background = '#4CAF50';
        
        setTimeout(() => {
            this.textContent = '💾 Sauvegarder';
            this.style.background = colors.primary;
        }, 2000);
    });
    
    // 💾 SAUVEGARDE AUTOMATIQUE À CHAQUE CHANGEMENT 💾
    function autoSaveColors() {
        const colors = {
            primary: document.getElementById('color-primary').value,
            secondary: document.getElementById('color-secondary').value,
            userMessage: document.getElementById('color-userMessage').value,
            botMessage: document.getElementById('color-botMessage').value
        };
        
        const userId = window.chatbotConfig?.userId || 2;
        
        // Sauvegarder automatiquement
        localStorage.setItem(`chatbot-colors-${userId}`, JSON.stringify(colors));
        console.log('💾 Sauvegarde automatique des couleurs');
    }
    
    console.log('🎉 Simple Customizer: Initialisation complète !');
})();
