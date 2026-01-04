<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionApiService
{
    private string $baseUrl;
    private string $apiKey;
    private string $instanceName;

    public function __construct()
    {
        $this->baseUrl = config('evolution-api.base_url');
        $this->apiKey = config('evolution-api.api_key');
        $this->instanceName = config('evolution-api.instance_name');
    }

    public function sendLeadNotification(Lead $lead): bool
    {
        try {
            $message = $this->formatLeadMessage($lead);
            $phoneNumber = $this->formatPhoneNumber($lead->whatsapp);
            $destinationPhone = config('evolution-api.destination_phone');

            if (!$destinationPhone) {
                Log::warning('Evolution API destination phone not configured');
                return false;
            }

            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
            ])->post("{$this->baseUrl}/message/sendText/{$this->instanceName}", [
                'number' => $destinationPhone,
                'text' => $message,
            ]);

            if ($response->successful()) {
                Log::info('Lead notification sent via Evolution API', [
                    'lead_id' => $lead->id,
                ]);
                return true;
            }

            Log::error('Failed to send lead notification via Evolution API', [
                'lead_id' => $lead->id,
                'response' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Exception sending lead notification via Evolution API', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function formatLeadMessage(Lead $lead): string
    {
        return "🎉 Novo Lead Capturado!\n\n" .
            "Nome: {$lead->name}\n" .
            "Email: {$lead->email}\n" .
            "WhatsApp: {$lead->whatsapp}\n" .
            "Fonte: {$lead->source}\n" .
            "Data: " . $lead->created_at->format('d/m/Y H:i:s');
    }

    private function formatPhoneNumber(string $phone): string
    {
        // Remove caracteres não numéricos
        $phone = preg_replace('/\D/', '', $phone);

        // Adiciona código do país se não tiver (assumindo Brasil)
        if (strlen($phone) === 11 && substr($phone, 0, 2) !== '55') {
            $phone = '55' . $phone;
        }

        return $phone;
    }
}

