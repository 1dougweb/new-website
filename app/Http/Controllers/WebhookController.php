<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();

            Log::info('Evolution API webhook received', [
                'payload' => $payload,
            ]);

            // Processar diferentes tipos de eventos da Evolution API
            $eventType = $payload['event'] ?? $payload['type'] ?? 'unknown';

            switch ($eventType) {
                case 'messages.upsert':
                case 'message':
                    // Processar mensagem recebida
                    $this->handleMessage($payload);
                    break;

                case 'connection.update':
                    // Processar atualização de conexão
                    $this->handleConnectionUpdate($payload);
                    break;

                default:
                    Log::info('Unhandled webhook event type', [
                        'type' => $eventType,
                        'payload' => $payload,
                    ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Webhook processed successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing Evolution API webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error processing webhook',
            ], 500);
        }
    }

    private function handleMessage(array $payload): void
    {
        // Processar mensagem recebida da Evolution API
        Log::info('Processing message from Evolution API', [
            'payload' => $payload,
        ]);

        // Aqui você pode adicionar lógica para processar mensagens recebidas
        // Por exemplo, atualizar status de leads, responder automaticamente, etc.
    }

    private function handleConnectionUpdate(array $payload): void
    {
        // Processar atualização de conexão
        Log::info('Processing connection update from Evolution API', [
            'payload' => $payload,
        ]);
    }
}

