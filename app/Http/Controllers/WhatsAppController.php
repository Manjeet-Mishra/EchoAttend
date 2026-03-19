<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Send test message via WhatsApp
     */
    public function sendTestMessage(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'message' => 'required|string',
        ]);

        $response = $this->whatsapp->sendMessage($request->to, $request->message);

        if ($response['success']) {
            // ✅ Success
            return redirect()
                ->back()
                ->with('success', '✅ WhatsApp message sent successfully!');
        }

        // ❌ Error case
        $error = $response['error'] ?? 'Unknown error';
        Log::error('WhatsApp Send Error: ' . $error);

        return redirect()
            ->back()
            ->with('error', '❌ Failed to send WhatsApp message: ' . $error);
    }
}
