<?php

namespace App\Helpers;

class WebhookHelper
{
    /**
     * Get webhook URL based on key configuration.
     *
     * @param string $key
     * @return string
     */
    public static function getUrl(string $key): string
    {
        // Default URL bisa diambil dari .env nantinya
        // Untuk sekarang kita sentralisasi logic yang sebelumnya hardcoded
        $baseUrl = config('services.n8n.webhook_url', 'http://localhost:5678/webhook');
        
        // Logic toggle yang ada di method controller lama ('')
        // Jika nanti butuh logic environment, bisa ditambahkan di sini
        
        switch ($key) {
            case 'getdata':
                return "{$baseUrl}/get-data";
            case 'augmented':
                return "{$baseUrl}/augmented"; // Sesuaikan dengan endpoint yang ada di controller lama
            case 'upload-refrensi':
                return "{$baseUrl}/upload-refrensi";
            default:
                throw new \Exception("Webhook key '{$key}' not found configuration.");
        }
    }
}
