<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
  /**
   * Send a WhatsApp text message
   *
   * @param string $to Receiver phone number with country code (e.g. 9198xxxxxx)
   * @param string $message Message text
   * @return array
   */
  public function sendMessage(string $to, string $message): array
  {
    try {
      $url = sprintf(
        'https://graph.facebook.com/%s/%s/messages',
        config('services.whatsapp.version'),
        config('services.whatsapp.phone_id')
      );

      $response = Http::withToken(config('services.whatsapp.token'))
        ->post($url, [
          'messaging_product' => 'whatsapp',
          'to' => $to,
          'type' => 'text',
          'text' => ['body' => $message],
        ]);

      if ($response->successful()) {
        return [
          'success' => true,
          'messages' => $response->json()['messages'] ?? [],
        ];
      }

      // ❌ Log detailed API error
      Log::error('WhatsApp API Error', [
        'url'    => $url,
        'status' => $response->status(),
        'body'   => $response->body(),
      ]);

      return [
        'success' => false,
        'status'  => $response->status(),
        'error'   => $response->json()['error']['message'] ?? $response->body(),
      ];
    } catch (\Exception $e) {
      // ❌ Catch network/unexpected errors
      Log::error('WhatsApp Exception', [
        'error' => $e->getMessage(),
      ]);

      return [
        'success' => false,
        'status'  => 500,
        'error'   => $e->getMessage(),
      ];
    }
  }
}
