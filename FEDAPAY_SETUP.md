# Installation et Configuration FedaPay

## 1. Ajouter les clés au fichier .env

Ajoutez ces lignes à votre fichier `.env` :

```env
FEDAPAY_API_KEY=pk_sandbox_n1ztvTAn55el_QYCgFBEUKzP
FEDAPAY_SECRET_KEY=sk_sandbox_4PRvId_3uZWcLJa9mRXLT7z0
FEDAPAY_MODE=sandbox
FEDAPAY_API_URL=https://sandbox-api.fedapay.com/v1
FEDAPAY_PAYMENT_URL=https://sandbox.fedapay.com
```

## 2. Installer le SDK FedaPay

Exécutez cette commande dans votre terminal :

```bash
composer require fedapay/php
```

## 3. Remplacer le code de simulation

Une fois le SDK installé, remplacez la fonction `createFedaPayPayment` dans `app/Http/Controllers/ClientController.php` par :

```php
private function createFedaPayPayment($data)
{
    try {
        // Configuration FedaPay
        \FedaPay\FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
        \FedaPay\FedaPay::setEnvironment('sandbox'); // ou 'production'
        
        // Créer la transaction FedaPay
        $transaction = \FedaPay\Transaction::create([
            'amount' => $data['amount'],
            'description' => $data['description'],
            'callback_url' => $data['callback_url'],
            'redirect_url' => $data['redirect_url'],
            'cancel_url' => $data['cancel_url'],
            'custom_data' => $data['custom_data']
        ]);
        
        // Générer l'URL de paiement
        $token = $transaction->generateToken();
        
        return $transaction->url;
        
    } catch (\Exception $e) {
        \Log::error('FedaPay Payment Creation Error', [
            'message' => $e->getMessage(),
            'data' => $data
        ]);
        throw $e;
    }
}
```

## 4. Tester le paiement

1. Redémarrez votre serveur Laravel
2. Cliquez sur "S'ABONNER" 
3. Vous serez redirigé vers la vraie page FedaPay
4. Utilisez les cartes de test FedaPay pour tester

## Cartes de test FedaPay

Pour les tests en mode sandbox :
- Numéro : 4242424242424242
- Date d'expiration : 12/25
- CVV : 123

## Passage en production

Pour passer en production :
1. Changez `FEDAPAY_MODE=sandbox` vers `FEDAPAY_MODE=production`
2. Utilisez vos clés de production FedaPay
3. Changez `\FedaPay\FedaPay::setEnvironment('sandbox');` vers `\FedaPay\FedaPay::setEnvironment('production');`
