<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Passwords\CanResetPassword;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable {
    use Notifiable, CanResetPassword;

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role',
        'credits',
        'messages_used',
        'ai_provider',
        'groq_api_key',
        'groq_api_key_encrypted',
        'openai_api_key',
        'openai_api_key_encrypted',
        'anthropic_api_key',
        'anthropic_api_key_encrypted',
        'selected_model',
        'api_key_expires_at',
        'api_key_type',
        'email_verified_at',
        'subscription_start_date',
        'subscription_end_date',
        'subscription_status'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'api_key_expires_at' => 'datetime',
        'credits' => 'integer',
        'subscription_start_date' => 'datetime',
        'subscription_end_date' => 'datetime',
    ];

    public function setPasswordAttribute($value) {
        $this->attributes['password'] = Hash::make($value);
    }

    public function sendPasswordResetNotification($token) {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function knowledgeBases() {
        return $this->hasMany(KnowledgeBase::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Vérifie si la clé API expire bientôt (dans 3 jours ou moins)
     */
    public function isApiKeyExpiringSoon(): bool
    {
        if (!$this->api_key_expires_at) {
            return false;
        }

        $expiresAt = \Carbon\Carbon::parse($this->api_key_expires_at);
        $now = \Carbon\Carbon::now();
        $threeDaysFromNow = $now->copy()->addDays(3);

        return $expiresAt->lte($threeDaysFromNow) && $expiresAt->gt($now);
    }

    /**
     * Vérifie si la clé API est expirée
     */
    public function isApiKeyExpired(): bool
    {
        if (!$this->api_key_expires_at) {
            return false;
        }

        return \Carbon\Carbon::parse($this->api_key_expires_at)->isPast();
    }

    /**
     * Obtient le nombre de jours avant expiration
     */
    public function getDaysUntilExpiration(): int
    {
        if (!$this->api_key_expires_at) {
            return -1;
        }

        $expiresAt = \Carbon\Carbon::parse($this->api_key_expires_at);
        $now = \Carbon\Carbon::now();
        
        return $now->diffInDays($expiresAt, false);
    }

    /**
     * Réinitialise le nombre de messages utilisés à 0
     */
    public function resetMessagesUsed(): void
    {
        $this->messages_used = 0;
        $this->save();
        
        \Log::info('Messages utilisés réinitialisés', [
            'user_id' => $this->id,
            'reason' => 'credit_zero_or_subscription_ended'
        ]);
    }

    /**
     * Vérifie et réinitialise les messages utilisés si les crédits sont à 0
     */
    public function checkAndResetMessagesIfCreditZero(): void
    {
        if ($this->credits <= 0) {
            $this->resetMessagesUsed();
        }
    }

    /**
     * Met à jour le statut d'abonnement de l'utilisateur
     */
    public function updateSubscriptionStatus(): void
    {
        $now = now();
        $oldStatus = $this->subscription_status;
        
        // Vérifier d'abord si les crédits sont à 0
        if ($this->credits <= 0) {
            $this->subscription_status = 'terminé';
        }
        // Ensuite, vérifier la logique d'abonnement normale
        elseif (!$this->subscription_start_date) {
            $this->subscription_status = 'inactif';
        } elseif ($this->subscription_end_date && $this->subscription_end_date->lt($now)) {
            $this->subscription_status = 'expiré';
            // Réinitialiser les messages utilisés quand l'abonnement se termine
            $this->resetMessagesUsed();
        } else {
            $this->subscription_status = 'abonné';
        }
        
        if ($oldStatus !== $this->subscription_status) {
            \Log::info('Statut abonnement mis à jour', [
                'user_id' => $this->id,
                'old_status' => $oldStatus,
                'new_status' => $this->subscription_status,
                'credits' => $this->credits,
                'start_date' => $this->subscription_start_date,
                'end_date' => $this->subscription_end_date
            ]);
        }
        
        $this->save();
    }

    /**
     * Vérifie si l'utilisateur est actuellement abonné
     */
    public function isSubscribed(): bool
    {
        $this->updateSubscriptionStatus();
        return in_array($this->subscription_status, ['abonné', 'expiré']);
    }
    
    /**
     * Vérifie si l'utilisateur a des crédits disponibles
     */
    public function hasCredits(): bool
    {
        $this->updateSubscriptionStatus();
        return $this->credits > 0;
    }

    /**
     * Démarre un abonnement mensuel de 30 jours
     */
    public function startMonthlySubscription(): void
    {
        $now = now();
        $this->subscription_start_date = $now;
        $this->subscription_end_date = $now->copy()->addDays(30);
        $this->subscription_status = 'abonné';
        
        // Réinitialiser les messages utilisés pour un nouveau cycle d'abonnement
        $this->resetMessagesUsed();
        
        $this->save();
    }

    /**
     * Prolonge l'abonnement de 30 jours
     */
    public function extendSubscription(): void
    {
        if ($this->subscription_end_date) {
            $this->subscription_end_date = $this->subscription_end_date->copy()->addDays(30);
        } else {
            $this->subscription_end_date = now()->addDays(30);
        }
        $this->subscription_status = 'abonné';
        $this->save();
    }

    /**
     * Vérifie si l'utilisateur a déjà été abonné au moins une fois
     */
    public function hasEverBeenSubscribed(): bool
    {
        // Vérifier s'il y a des transactions complétées
        return $this->transactions()->where('status', 'completed')->exists();
    }

    /**
     * Obtient le nombre de jours restants dans l'abonnement
     */
    public function getDaysRemainingInSubscription(): int
    {
        $this->updateSubscriptionStatus();
        
        if (!$this->subscription_end_date || $this->subscription_status !== 'abonné') {
            return 0;
        }
        
        return now()->diffInDays($this->subscription_end_date, false);
    }

    /**
     * Vérifie si l'abonnement expire dans 3 jours ou moins
     */
    public function isSubscriptionExpiringSoon(): bool
    {
        $this->updateSubscriptionStatus();
        
        if (!$this->subscription_end_date || $this->subscription_status !== 'abonné') {
            return false;
        }
        
        $daysRemaining = $this->getDaysRemainingInSubscription();
        return $daysRemaining <= 3 && $daysRemaining > 0;
    }
}
