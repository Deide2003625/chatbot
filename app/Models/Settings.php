<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Settings extends Model
{
    protected $fillable = ['key', 'value', 'type', 'description'];
    
    /**
     * Obtenir une valeur de configuration
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("settings.{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }
            
            return match($setting->type) {
                'boolean' => (bool) $setting->value,
                'integer' => (int) $setting->value,
                'float' => (float) $setting->value,
                'array' => json_decode($setting->value, true),
                default => $setting->value,
            };
        });
    }
    
    /**
     * Définir une valeur de configuration
     */
    public static function set(string $key, $value, string $type = 'string', string $description = null): void
    {
        $stringValue = match($type) {
            'array' => json_encode($value),
            default => (string) $value,
        };
        
        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $stringValue,
                'type' => $type,
                'description' => $description,
            ]
        );
        
        // Vider tout le cache des settings pour garantir la mise à jour immédiate
        static::clearSettingsCache();
    }
    
    /**
     * Vider tout le cache des settings
     */
    public static function clearSettingsCache(): void
    {
        $settings = static::all();
        foreach ($settings as $setting) {
            Cache::forget("settings.{$setting->key}");
        }
        Cache::forget('settings.all');
        Cache::forget('settings.pricing_config');
    }
    
    /**
     * Obtenir toute la configuration des tarifs
     */
    public static function getPricingConfig(): array
    {
        return Cache::remember('settings.pricing_config', 3600, function () {
            return [
                'starter' => [
                    'credits' => static::get('starter_credits', 1500),
                    'price' => static::get('starter_price', 15),
                    'messages' => static::get('starter_messages'),
                ],
                'pro' => [
                    'credits' => static::get('pro_credits', 11000),
                    'price' => static::get('pro_price', 99),
                    'messages' => static::get('pro_messages'),
                ],
                'business' => [
                    'credits' => static::get('business_credits', 25000),
                    'price' => static::get('business_price', 199),
                    'messages' => static::get('business_messages'),
                ],
                'enterprise' => [
                    'credits' => static::get('enterprise_credits', 80000),
                    'price' => static::get('enterprise_price', 599),
                    'messages' => static::get('enterprise_messages'),
                ],
                'credits_per_message' => static::get('credits_per_message', 13),
                'low_credit_alert' => static::get('low_credit_alert', 10),
                'currency' => static::get('currency', 'EUR'),
            ];
        });
    }
}
