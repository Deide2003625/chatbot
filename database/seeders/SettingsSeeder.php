<?php

use Illuminate\Database\Seeder;
use App\Models\Settings;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Configuration initiale des tarifs
        $settings = [
            // Packs de crédits
            ['key' => 'starter_credits', 'value' => '1500', 'type' => 'integer', 'description' => 'Crédits pour le pack Starter'],
            ['key' => 'starter_price', 'value' => '15', 'type' => 'float', 'description' => 'Prix du pack Starter en euros'],
            ['key' => 'starter_messages', 'value' => null, 'type' => 'integer', 'description' => 'Messages estimés pour le pack Starter'],
            
            ['key' => 'pro_credits', 'value' => '11000', 'type' => 'integer', 'description' => 'Crédits pour le pack Pro'],
            ['key' => 'pro_price', 'value' => '99', 'type' => 'float', 'description' => 'Prix du pack Pro en euros'],
            ['key' => 'pro_messages', 'value' => null, 'type' => 'integer', 'description' => 'Messages estimés pour le pack Pro'],
            
            ['key' => 'business_credits', 'value' => '25000', 'type' => 'integer', 'description' => 'Crédits pour le pack Business'],
            ['key' => 'business_price', 'value' => '199', 'type' => 'float', 'description' => 'Prix du pack Business en euros'],
            ['key' => 'business_messages', 'value' => null, 'type' => 'integer', 'description' => 'Messages estimés pour le pack Business'],
            
            ['key' => 'enterprise_credits', 'value' => '80000', 'type' => 'integer', 'description' => 'Crédits pour le pack Enterprise'],
            ['key' => 'enterprise_price', 'value' => '599', 'type' => 'float', 'description' => 'Prix du pack Enterprise en euros'],
            ['key' => 'enterprise_messages', 'value' => null, 'type' => 'integer', 'description' => 'Messages estimés pour le pack Enterprise'],
            
            // Configuration du chatbot
            ['key' => 'credits_per_message', 'value' => '13', 'type' => 'integer', 'description' => 'Coût en crédits par message du chatbot'],
            ['key' => 'low_credit_alert', 'value' => '10', 'type' => 'integer', 'description' => 'Seuil d\'alerte de crédits bas'],
            ['key' => 'currency', 'value' => 'EUR', 'type' => 'string', 'description' => 'Devise utilisée'],
        ];

        foreach ($settings as $setting) {
            Settings::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'description' => $setting['description'],
                ]
            );
        }
    }
}
