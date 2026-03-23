<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class DeliveryWebhookController extends Controller
{
    /**
     * Generic receiver for delivery partner status updates.
     * Expects a JSON payload with order tracking info.
     */
    public function handle(Request $request, $partner_id)
    {
        // 1. Structural Secret Verification
        $secret = SystemSetting::get('tracking_webhook_secret');
        if ($secret && $request->header('X-Webhook-Secret') !== $secret) {
            return response()->json(['error' => 'Verification pulse failed'], 403);
        }

        // 2. Extract authoritative pulse data (Depends on Partner API format)
        // For demo: Assuming { "awb": "...", "status": "shipped|delivered|processing" }
        $awb = $request->input('awb');
        $status = $request->input('status');

        if (!$awb) {
            return response()->json(['error' => 'AWB pulse null'], 400);
        }

        // 3. Synchronize Order Life-Cycle
        $order = Order::where('tracking_id', $awb)
                    ->orWhere('shipping_id', $awb)
                    ->first();

        if ($order) {
            // Map the API status to our internal pulses if needed
            $mappedStatus = $this->mapStatus($status);
            $order->update(['status' => $mappedStatus]);
            
            return response()->json(['success' => true, 'message' => 'Pulse synchronized: ' . $mappedStatus]);
        }

        return response()->json(['error' => 'Order pulse not found'], 404);
    }

    private function mapStatus($status)
    {
        $status = strtolower($status);
        if (str_contains($status, 'delivered')) return 'delivered';
        if (str_contains($status, 'ship') || str_contains($status, 'transit')) return 'shipped';
        if (str_contains($status, 'out')) return 'shipped'; // Out for delivery
        return $status;
    }
}
