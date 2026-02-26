<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller {
    public function index() {
        $user = auth()->user();
        $knowledgeBases = $user->knowledgeBases()->get();
        $purchases = $user->transactions()->latest()->get(); // Utiliser la relation transactions()
        
        // Mettre à jour le statut d'abonnement
        $user->updateSubscriptionStatus();
        
        return view('client.dashboard', compact('user', 'knowledgeBases', 'purchases'));
    }

    /**
     * Supprimer une transaction
     */
    public function deleteTransaction($id)
    {
        try {
            $user = auth()->user();
            $transaction = $user->transactions()->findOrFail($id);
            
            // Si la transaction est complétée, on retire les crédits
            if ($transaction->status === 'completed') {
                $user->credits -= $transaction->credits;
                $user->save();
                
                // Si c'était le seul abonnement, mettre à jour le statut
                $user->updateSubscriptionStatus();
            }
            
            $transaction->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Transaction supprimée avec succès'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur suppression transaction', [
                'message' => $e->getMessage(),
                'transaction_id' => $id,
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Impossible de supprimer cette transaction'
            ], 500);
        }
    }

    public function uploadFile(Request $request) {
        $request->validate([
            'file'=>'required|file|mimes:txt,pdf,doc,docx'
        ]);

        $file = $request->file('file');
        $path = $file->store('knowledge_files', 'public');

        KnowledgeBase::create([
            'user_id' => auth()->id(),
            'content' => 'Contenu du fichier ' . $file->getClientOriginalName() . ' (à extraire)',
            'filename'=> $file->getClientOriginalName(),
            'filepath'=> $path,
            'source' => 'Fichier uploadé: ' . $file->getClientOriginalName()
        ]);

        return back()->with('success', 'Fichier uploadé');
    }

    public function updateProfile(Request $request) {
        $request->validate([
            'name'=>'required', 'password'=>'nullable|min:6'
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        if ($request->password) $user->password = $request->password;
        $user->save();

        return back()->with('success', 'Profil mis à jour');
    }

    public function saveKnowledge(Request $request) {
        $request->validate([
            'content' => 'required|string',
        ]);

        KnowledgeBase::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
            'source' => 'Texte ajouté manuellement',
        ]);

        return back()->with('success', 'Contenu ajouté à la base de connaissances');
    }

    /**
     * Supprimer une entrée de la base de connaissances
     */
    public function deleteKnowledge($id)
    {
        $knowledge = KnowledgeBase::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Supprimer le fichier physique s'il existe
        if ($knowledge->filepath && \Storage::disk('public')->exists($knowledge->filepath)) {
            \Storage::disk('public')->delete($knowledge->filepath);
        }

        $knowledge->delete();

        return back()->with('success', 'Entrée supprimée de la base de connaissances');
    }

    /**
     * Créer une transaction FedaPay
     */
    public function createFedaPayTransaction(Request $request)
    {
        try {
            $request->validate([
                'credits' => 'required|integer|min:100',
                'price' => 'required|numeric|min:1',
                'package_name' => 'required|string'
            ]);

            // Créer la transaction en base de données
            $transactionId = uniqid('FP_');
            $amount = $request->price; // En euros pour le modal
            $description = "Achat pack {$request->package_name} - {$request->credits} crédits";

            $transaction = \App\Models\Transaction::create([
                'user_id' => auth()->id(),
                'credits' => $request->credits,
                'price' => $request->price,
                'package_name' => $request->package_name,
                'status' => 'pending',
                'transaction_id' => $transactionId,
                'payment_url' => null, // Pas d'URL de paiement pour le modal
                'fedapay_transaction_id' => null
            ]);

            // Répondre avec les données pour le modal
            return response()->json([
                'success' => true,
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'description' => $description,
                'credits' => $request->credits,
                'package_name' => $request->package_name
            ]);

        } catch (\Exception $e) {
            \Log::error('FedaPay Transaction Error', [
                'message' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du paiement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Callback FedaPay après paiement (pour redirection directe)
     */
    public function fedaPayCallback(Request $request)
    {
        try {
            // Récupérer les données du callback FedaPay
            $fedapayTransactionId = $request->input('transaction_id');
            $status = $request->input('status'); // 'approved' ou 'failed'
            $ourTransactionId = $request->input('our_transaction_id'); // Notre ID passé en paramètre

            // Si notre ID n'est pas dans les données FedaPay, le récupérer depuis l'URL
            if (!$ourTransactionId) {
                $ourTransactionId = $request->query('transaction_id');
            }

            if (!$ourTransactionId) {
                \Log::error('FedaPay Callback: transaction_id manquant', $request->all());
                return redirect()->route('client.dashboard')
                    ->with('error', 'Transaction non trouvée');
            }

            // Trouver notre transaction
            $transaction = \App\Models\Transaction::where('transaction_id', $ourTransactionId)
                ->where('user_id', auth()->id())
                ->first();

            if (!$transaction) {
                \Log::error('FedaPay Callback: transaction non trouvée', ['transaction_id' => $ourTransactionId]);
                return redirect()->route('client.dashboard')
                    ->with('error', 'Transaction non trouvée');
            }

            // Mettre à jour la transaction avec l'ID FedaPay
            $transaction->fedapay_transaction_id = $fedapayTransactionId;

            if ($status === 'approved') {
                // Mettre à jour les crédits de l'utilisateur
                $user = auth()->user();
                $user->credits = ($user->credits ?? 0) + $transaction->credits;
                $user->save();

                // Mettre à jour le statut de la transaction
                $transaction->status = 'completed';
                $transaction->save();

                \Log::info('FedaPay Paiement réussi', [
                    'transaction_id' => $ourTransactionId,
                    'fedapay_transaction_id' => $fedapayTransactionId,
                    'user_id' => auth()->id(),
                    'credits_ajoutes' => $transaction->credits
                ]);

                return redirect()->route('client.fedapay.success')
                    ->with('success', 'Paiement réussi ! Vos crédits ont été ajoutés.');
            } else {
                $transaction->status = 'failed';
                $transaction->save();

                \Log::error('FedaPay Paiement échoué', [
                    'transaction_id' => $ourTransactionId,
                    'fedapay_transaction_id' => $fedapayTransactionId,
                    'status' => $status
                ]);

                return redirect()->route('client.fedapay.cancel')
                    ->with('error', 'Le paiement a échoué.');
            }

        } catch (\Exception $e) {
            \Log::error('FedaPay Callback Error', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return redirect()->route('client.dashboard')
                ->with('error', 'Erreur lors du traitement du paiement');
        }
    }

    /**
     * Page de succès après paiement
     */
    public function fedaPaySuccess()
    {
        return view('client.payment-success');
    }

    /**
     * Page d'annulation après paiement
     */
    public function fedaPayCancel()
    {
        return view('client.payment-cancel');
    }
}
